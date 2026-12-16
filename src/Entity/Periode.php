<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\PeriodeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PeriodeRepository::class)]
#[ORM\Table(name: "periode")]
class Periode
{
	#[ORM\Id]
	#[ORM\GeneratedValue]
	#[ORM\Column]
	private ?int $id = null;

	#[ORM\ManyToOne(targetEntity: Utilisateur::class)]
	#[ORM\JoinColumn(nullable: false)]
	private ?Utilisateur $utilisateur = null;

	#[ORM\Column(type: Types::DATE_MUTABLE)]
	private ?\DateTimeInterface $dateDebut = null;

	#[ORM\Column(type: Types::DATE_MUTABLE)]
	private ?\DateTimeInterface $dateFin = null;

	#[ORM\Column(length: 100, nullable: true)]
	private ?string $libelle = null;

	#[ORM\Column(type: "decimal", precision: 8, scale: 2)]
	private string $montantBase = "7.00";

	#[ORM\Column]
	private bool $estCloture = false;

	#[ORM\Column(type: "decimal", precision: 8, scale: 2, nullable: true)]
	private ?string $montantFinal = null;

	public function getId(): ?int
	{
		return $this->id;
	}

	public function getUtilisateur(): ?Utilisateur
	{
		return $this->utilisateur;
	}
	public function setUtilisateur(Utilisateur $u): static
	{
		$this->utilisateur = $u;
		return $this;
	}

	public function getDateDebut(): ?\DateTimeInterface
	{
		return $this->dateDebut;
	}
	public function setDateDebut(\DateTimeInterface $d): static
	{
		$this->dateDebut = $d;
		return $this;
	}

	public function getDateFin(): ?\DateTimeInterface
	{
		return $this->dateFin;
	}
	public function setDateFin(\DateTimeInterface $d): static
	{
		$this->dateFin = $d;
		return $this;
	}

	public function getLibelle(): ?string
	{
		return $this->libelle;
	}
	public function setLibelle(?string $l): static
	{
		$this->libelle = $l;
		return $this;
	}

	public function getMontantBase(): string
	{
		return $this->montantBase;
	}
	public function setMontantBase(string $m): static
	{
		$this->montantBase = $m;
		return $this;
	}

	public function isEstCloture(): bool
	{
		return $this->estCloture;
	}
	public function setEstCloture(bool $c): static
	{
		$this->estCloture = $c;
		return $this;
	}

	public function getMontantFinal(): ?string
	{
		return $this->montantFinal;
	}
	public function setMontantFinal(?string $m): static
	{
		$this->montantFinal = $m;
		return $this;
	}
}
