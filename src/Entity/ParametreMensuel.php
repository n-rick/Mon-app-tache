<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\ParametreMensuelRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParametreMensuelRepository::class)]
#[ORM\Table(name: "parametre_mensuel")]
class ParametreMensuel
{
	#[ORM\Id]
	#[ORM\GeneratedValue]
	#[ORM\Column]
	private ?int $id = null;

	#[ORM\ManyToOne(targetEntity: Utilisateur::class)]
	#[ORM\JoinColumn(nullable: false)]
	private ?Utilisateur $utilisateur = null;

	#[ORM\Column(length: 7)]
	private ?string $mois = null; // Format YYYY-MM

	#[ORM\Column]
	private bool $estCloture = false;

	#[ORM\Column(type: "decimal", precision: 8, scale: 2, nullable: true)]
	private ?string $montantFinal = null;

	#[ORM\Column(type: 'decimal', precision: 8, scale: 2)]
    private string $montantBase = '15.00';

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

	public function getMois(): ?string
	{
		return $this->mois;
	}

	public function setMois(string $mois): static
	{
		$this->mois = $mois;

		return $this;
	}

	public function isEstCloture(): ?bool
	{
		return $this->estCloture;
	}

	public function setEstCloture(bool $estCloture): static
	{
		$this->estCloture = $estCloture;

		return $this;
	}

	public function getMontantFinal(): ?string
	{
		return $this->montantFinal;
	}

	public function setMontantFinal(?string $montantFinal): static
	{
		$this->montantFinal = $montantFinal;

		return $this;
	}

    public function getMontantBase(): string
    {
        return $this->montantBase;
    }

    public function setMontantBase(string $montantBase): static
    {
        $this->montantBase = $montantBase;
        return $this;
    }
}
