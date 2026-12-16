<?php
declare(strict_types=1);

namespace App\Form;

use App\Enum\JourSemaineEnum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ConfigurationType extends AbstractType
{
	public function buildForm(FormBuilderInterface $builder, array $options): void
	{
		$builder
			->add("montantBaseDefaut", NumberType::class, [
				"label" => "Montant de base (€)",
				"scale" => 2,
				"html5" => true,
			])
			->add("jourDebut", EnumType::class, [
				"class" => JourSemaineEnum::class,
				"choice_label" => fn(JourSemaineEnum $j) => $j->libelle(),
				"label" => "Jour de début du cycle",
			])
			->add("dureeCycleJours", IntegerType::class, [
				"label" => "Durée du cycle (en jours)",
				"attr" => ["min" => 1, "max" => 31],
			]);
	}

	public function configureOptions(OptionsResolver $resolver): void
	{
		$resolver->setDefaults([
			"data_class" => \App\Entity\Configuration::class,
		]);
	}
}
