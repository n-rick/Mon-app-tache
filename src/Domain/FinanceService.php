<?php
declare(strict_types=1);

namespace App\Domain;

use App\Dto\ResumeFinancierDto;
use App\Entity\Journal;
use App\Entity\ParametreMensuel;
use App\Entity\Utilisateur;
use App\Enum\TypeJournalEnum;
use Doctrine\ORM\EntityManagerInterface;

final class FinanceService
{
    private const MONTANT_BASE_DEFAUT = '15.00';

    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {}

    public function ouvrirMois(Utilisateur $user, string $mois): ParametreMensuel
    {
        $param = $this->em->getRepository(ParametreMensuel::class)
            ->findOneBy(['utilisateur' => $user, 'mois' => $mois]);

        if (!$param) {
            $param = new ParametreMensuel();
            $param->setUtilisateur($user);
            $param->setMois($mois);
            $this->em->persist($param);
        }

        $param->setMontantBase(self::MONTANT_BASE_DEFAUT);
        $param->setEstCloture(false);
        $param->setMontantFinal(null);

        $user->setSoldeActuel(self::MONTANT_BASE_DEFAUT);

        $this->em->flush();
        return $param;
    }

    public function cloturerMois(Utilisateur $user, string $mois): ParametreMensuel
    {
        $param = $this->em->getRepository(ParametreMensuel::class)
            ->findOneBy(['utilisateur' => $user, 'mois' => $mois]);

        if (!$param) {
            $param = $this->ouvrirMois($user, $mois);
        }

        $resume = $this->getResumeMensuel($user, $mois);
        $param->setMontantFinal($resume->soldeActuel);
        $param->setEstCloture(true);

        $this->em->flush();
        return $param;
    }

    public function getResumeMensuel(Utilisateur $user, ?string $mois = null): ResumeFinancierDto
    {
        $mois = $mois ?? date('Y-m');

        $param = $this->em->getRepository(ParametreMensuel::class)
            ->findOneBy(['utilisateur' => $user, 'mois' => $mois]);

        $base = (float) ($param?->getMontantBase() ?? self::MONTANT_BASE_DEFAUT);

        $debut = new \DateTimeImmutable($mois . '-01 00:00:00');
        $fin = $debut->modify('last day of this month')->setTime(23, 59, 59);

        $journaux = $this->em->getRepository(Journal::class)
            ->createQueryBuilder('j')
            ->where('j.utilisateur = :user')
            ->andWhere('j.dateOperation BETWEEN :debut AND :fin')
            ->setParameter('user', $user)
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->getQuery()
            ->getResult();

        $totalBonus = 0.0;
        $totalMalus = 0.0;

        foreach ($journaux as $journal) {
            $montant = (float) $journal->getMontant();
            if ($montant > 0) {
                $totalBonus += $montant;
            } elseif ($montant < 0) {
                $totalMalus += abs($montant);
            }
        }

        $solde = max(0.0, $base + $totalBonus - $totalMalus);

        // On synchronise le champ soldeActuel pour l'affichage rapide
        if ($param && !$param->isEstCloture()) {
            $user->setSoldeActuel(number_format($solde, 2, '.', ''));
        }

        return new ResumeFinancierDto(
            mois: $mois,
            montantBase: number_format($base, 2, '.', ''),
            totalMalus: number_format($totalMalus, 2, '.', ''),
            totalBonus: number_format($totalBonus, 2, '.', ''),
            soldeActuel: number_format($solde, 2, '.', ''),
            estCloture: $param?->isEstCloture() ?? false,
            montantFinal: $param?->getMontantFinal(),
        );
    }

    public function crediter(Utilisateur $user, string $montant, TypeJournalEnum $type, string $description): void
    {
        $montant = abs((float) $montant);
        if ($montant <= 0) return;

        $nouveauSolde = max(0.0, (float) $user->getSoldeActuel() + $montant);
        $user->setSoldeActuel(number_format($nouveauSolde, 2, '.', ''));

        $journal = new Journal();
        $journal->setUtilisateur($user);
        $journal->setDateOperation(new \DateTime());
        $journal->setMontant(number_format($montant, 2, '.', ''));
        $journal->setType($type);
        $journal->setDescription($description);

        $this->em->persist($journal);
        $this->em->flush();
    }

    public function debiter(Utilisateur $user, string $montantDemande, TypeJournalEnum $type, string $description): void
    {
        $soldeActuel = (float) $user->getSoldeActuel();
        $montantDemande = abs((float) $montantDemande);

        $montantEffectif = min($soldeActuel, $montantDemande);
        if ($montantEffectif <= 0) return;

        $nouveauSolde = max(0.0, $soldeActuel - $montantEffectif);
        $user->setSoldeActuel(number_format($nouveauSolde, 2, '.', ''));

        $journal = new Journal();
        $journal->setUtilisateur($user);
        $journal->setDateOperation(new \DateTime());
        $journal->setMontant(number_format(-$montantEffectif, 2, '.', ''));
        $journal->setType($type);
        $journal->setDescription($description);

        $this->em->persist($journal);
        $this->em->flush();
    }
}
