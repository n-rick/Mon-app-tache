<?php
declare(strict_types=1);

namespace App\Form;

use App\Entity\ModeleTache;
use App\Entity\Utilisateur;
use App\Enum\RoleEnum;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TachePlanifieeType extends AbstractType
{
	public function buildForm(FormBuilderInterface $builder, array $options): void
	{
		$builder
			->add("modeleTache", EntityType::class, [
				"class" => ModeleTache::class,
				"choice_label" => fn(ModeleTache $m) => $m->getIcone() .
					" " .
					$m->getNom(),
				"label" => "Tâche",
			])
			->add("datePrevue", DateType::class, [
				"widget" => "single_text",
				"label" => "Date",
			])
			->add("assignations", EntityType::class, [
				"class" => Utilisateur::class,
				"multiple" => true,
				"expanded" => true, // cases à cocher
				"choice_label" => "prenom",
				"label" => "Pour qui ?",
				"query_builder" => fn(EntityRepository $er) => $er
					->createQueryBuilder("u")
					->where("u.role = :role")
					->setParameter("role", RoleEnum::ENFANT->value)
					->orderBy("u.prenom", "ASC"),
			]);
	}

	public function configureOptions(OptionsResolver $resolver): void
	{
		$resolver->setDefaults([
			"csrf_protection" => true,
		]);
	}
}
