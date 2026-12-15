<?php
declare(strict_types=1);

namespace App\Form;

use App\Entity\ModeleTache;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ModeleTacheType extends AbstractType
{
	public function buildForm(FormBuilderInterface $builder, array $options): void
	{
		$builder
			->add("code", TextType::class)
			->add("nom", TextType::class)
			->add("icone", TextType::class)
			->add("dureeParDefaut", IntegerType::class, ["required" => false])
            ->add('montant', NumberType::class, [
                'scale' => 2,
                'html5' => true,
                'required' => false,
                'empty_data' => null,
            ]);
	}

	public function configureOptions(OptionsResolver $resolver): void
	{
		$resolver->setDefaults([
			"data_class" => ModeleTache::class,
		]);
	}
}
