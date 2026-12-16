<?php
declare(strict_types=1);

namespace App\Domain;

use App\Entity\Configuration;
use App\Repository\ConfigurationRepository;
use Doctrine\ORM\EntityManagerInterface;

final class ConfigurationService
{
	public function __construct(
		private readonly ConfigurationRepository $repository,
		private readonly EntityManagerInterface $em
	) {
	}

	public function getConfiguration(): Configuration
	{
		$config = $this->repository->findOneBy([]);

		if (!$config) {
			$config = new Configuration();
			$this->em->persist($config);
			$this->em->flush();
		}

		return $config;
	}

	/**
	 * Retourne le début du cycle contenant la date de référence (à 00:00:00).
	 */
	public function getDebutCycle(\DateTimeInterface $ref): \DateTimeImmutable
	{
		$config = $this->getConfiguration();
		$jourActuel = (int) $ref->format("N"); // 1 = lundi ... 7 = dimanche
		$jourDebut = $config->getJourDebut()->value;

		$diff = ($jourActuel - $jourDebut + 7) % 7;

		return (new \DateTimeImmutable($ref->format("Y-m-d")))
			->modify("-{$diff} days")
			->setTime(0, 0, 0);
	}

	/**
	 * Retourne la fin du cycle contenant la date de référence (à 23:59:59).
	 */
	public function getFinCycle(\DateTimeInterface $ref): \DateTimeImmutable
	{
		$config = $this->getConfiguration();
		$debut = $this->getDebutCycle($ref);

		return $debut
			->modify("+" . ($config->getDureeCycleJours() - 1) . " days")
			->setTime(23, 59, 59);
	}

	/**
	 * Retourne la liste des jours (DateTimeImmutable) du cycle contenant la date de référence.
	 *
	 * @return \DateTimeImmutable[]
	 */
	public function getJoursCycle(\DateTimeInterface $ref): array
	{
		$config = $this->getConfiguration();
		$debut = $this->getDebutCycle($ref);

		$jours = [];
		for ($i = 0; $i < $config->getDureeCycleJours(); $i++) {
			$jours[] = $debut->modify("+{$i} days");
		}

		return $jours;
	}
}
