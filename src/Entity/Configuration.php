<?php
declare(strict_types=1);

namespace App\Entity;

use App\Enum\JourSemaineEnum;
use App\Repository\ConfigurationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ConfigurationRepository::class)]
#[ORM\Table(name: "configuration")]
class Configuration
{
	#[ORM\Id]
	#[ORM\GeneratedValue]
	#[ORM\Column]
	private ?int $id = null;

	#[ORM\Column(type: "decimal", precision: 8, scale: 2)]
	private string $montantBaseDefaut = "7.00";

	#[ORM\Column(type: "smallint", enumType: JourSemaineEnum::class)]
	private JourSemaineEnum $jourDebut = JourSemaineEnum::MARDI;

	#[ORM\Column]
	private int $dureeCycleJours = 9;

	public function getId(): ?int
	{
		return $this->id;
	}

	public function getMontantBaseDefaut(): string
	{
		return $this->montantBaseDefaut;
	}
	public function setMontantBaseDefaut(string $montant): static
	{
		$this->montantBaseDefaut = $montant;
		return $this;
	}

	public function getJourDebut(): JourSemaineEnum
	{
		return $this->jourDebut;
	}
	public function setJourDebut(JourSemaineEnum $jour): static
	{
		$this->jourDebut = $jour;
		return $this;
	}

	public function getDureeCycleJours(): int
	{
		return $this->dureeCycleJours;
	}
	public function setDureeCycleJours(int $duree): static
	{
		$this->dureeCycleJours = $duree;
		return $this;
	}
}
