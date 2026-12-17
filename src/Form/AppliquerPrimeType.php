<?php
declare(strict_types=1);

namespace App\Form;

use App\Entity\Prime;
use App\Entity\Utilisateur;
use App\Enum\RoleEnum;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class AppliquerPrimeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('enfant', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => 'prenom',
                'label' => 'Enfant',
                'query_builder' => fn(EntityRepository $er) => $er->createQueryBuilder('u')
                    ->where('u.role = :role')->setParameter('role', RoleEnum::ENFANT->value)
                    ->orderBy('u.prenom', 'ASC'),
            ])
            ->add('prime', EntityType::class, [
                'class' => Prime::class,
                'choice_label' => fn(Prime $p) => $p->getLibelle() . ' (' . $p->getMontantDefaut() . ' €)',
                'label' => 'Prime',
                'query_builder' => fn(EntityRepository $er) => $er->createQueryBuilder('p')
                    ->where('p.actif = true')->orderBy('p.libelle', 'ASC'),
            ]);
    }
}
