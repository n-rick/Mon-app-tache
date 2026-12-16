<?php
declare(strict_types=1);

namespace App\Form;

use App\Entity\Utilisateur;
use App\Enum\RoleEnum;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class MouvementFinancierType extends AbstractType
{
	public function buildForm(FormBuilderInterface $builder, array $options): void
	{
		$builder
			->add("enfant", EntityType::class, [
				"class" => Utilisateur::class,
				"choice_label" => "prenom",
				"label" => "Enfant",
				"query_builder" => fn(EntityRepository $er) => $er
					->createQueryBuilder("u")
					->where("u.role = :role")
					->setParameter("role", RoleEnum::ENFANT->value)
					->orderBy("u.prenom", "ASC"),
			])
			->add("type", ChoiceType::class, [
				"choices" => [
					"Bonus (+)" => "BONUS",
					"Malus (-)" => "MALUS",
				],
				"label" => "Type",
			])
			->add("montant", NumberType::class, [
				"scale" => 2,
				"html5" => true,
				"label" => "Montant (€)",
			])
			->add("motif", TextType::class, [
				"label" => "Motif",
			]);
	}

	public function configureOptions(OptionsResolver $resolver): void
	{
		$resolver->setDefaults([]);
	}
}
