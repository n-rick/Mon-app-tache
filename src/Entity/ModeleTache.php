<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\ModeleTacheRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModeleTacheRepository::class)]
#[ORM\Table(name: "modele_tache")]
class ModeleTache
{
	#[ORM\Id]
	#[ORM\GeneratedValue]
	#[ORM\Column]
	private ?int $id = null;

	#[ORM\Column(length: 20, unique: true)]
	private ?string $code = null; // ex: 01_ASPI

	#[ORM\Column(length: 100)]
	private ?string $nom = null;

	#[ORM\Column(length: 10)]
	private ?string $icone = null; // ex: 🧹

	#[ORM\Column(nullable: true)]
	private ?int $dureeParDefaut = null; // en minutes

	#[ORM\Column(type: "decimal", precision: 8, scale: 2, nullable: true)]
	private ?string $montant = "0.00";

	public function getId(): ?int
	{
		return $this->id;
	}

	public function getCode(): ?string
	{
		return $this->code;
	}

	public function setCode(?string $code): static
	{
		$this->code = $code;

		return $this;
	}

	public function getNom(): ?string
	{
		return $this->nom;
	}

	public function setNom(?string $nom): static
	{
		$this->nom = $nom;

		return $this;
	}

	public function getIcone(): ?string
	{
		return $this->icone;
	}

	public function setIcone(?string $icone): static
	{
		$this->icone = $icone;

		return $this;
	}

	public function getDureeParDefaut(): ?int
	{
		return $this->dureeParDefaut;
	}

	public function setDureeParDefaut(?int $dureeParDefaut): static
	{
		$this->dureeParDefaut = $dureeParDefaut;

		return $this;
	}

	public function getMontant(): ?string
	{
		return $this->montant;
	}

	public function setMontant(?string $montant): static
	{
		$this->montant = $montant;
		return $this;
	}
}
