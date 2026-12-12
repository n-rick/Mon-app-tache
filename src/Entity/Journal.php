<?php
declare(strict_types=1);

namespace App\Entity;

use App\Enum\TypeJournalEnum;
use App\Repository\JournalRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JournalRepository::class)]
#[ORM\Table(name: "journal")]
class Journal
{
	#[ORM\Id]
	#[ORM\GeneratedValue]
	#[ORM\Column]
	private ?int $id = null;

	#[ORM\ManyToOne(targetEntity: Utilisateur::class)]
	#[ORM\JoinColumn(nullable: false)]
	private ?Utilisateur $utilisateur = null;

	#[ORM\Column(type: Types::DATETIME_MUTABLE)]
	private ?\DateTimeInterface $dateOperation = null;

	#[ORM\Column(type: "decimal", precision: 8, scale: 2)]
	private string $montant = "0.00";

	#[ORM\Column(type: "string", enumType: TypeJournalEnum::class)]
	private TypeJournalEnum $type;

	#[ORM\Column(length: 255)]
	private ?string $description = null;

	public function getId(): ?int
	{
		return $this->id;
	}

	public function getUtilisateur(): ?Utilisateur
	{
		return $this->utilisateur;
	}

	public function setUtilisateur(?Utilisateur $utilisateur): static
	{
		$this->utilisateur = $utilisateur;

		return $this;
	}

	public function getDateOperation(): ?\DateTimeInterface
	{
		return $this->dateOperation;
	}

	public function setDateOperation(?\DateTimeInterface $dateOperation): static
	{
		$this->dateOperation = $dateOperation;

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

	public function getType(): ?TypeJournalEnum
	{
		return $this->type;
	}

	public function setType(TypeJournalEnum $type): static
	{
		$this->type = $type;

		return $this;
	}

	public function getDescription(): ?string
	{
		return $this->description;
	}

	public function setDescription(?string $description): static
	{
		$this->description = $description;

		return $this;
	}
}
