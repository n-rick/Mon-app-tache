<?php
declare(strict_types=1);

namespace App\Entity;

use App\Enum\PenaliteEnum;
use App\Repository\TachePlanifieeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TachePlanifieeRepository::class)]
#[ORM\Table(name: "tache_planifiee")]
class TachePlanifiee
{
	#[ORM\Id]
	#[ORM\GeneratedValue]
	#[ORM\Column]
	private ?int $id = null;

	#[ORM\ManyToOne(targetEntity: ModeleTache::class)]
	#[ORM\JoinColumn(nullable: false)]
	private ?ModeleTache $modeleTache = null;

	#[ORM\ManyToOne(targetEntity: StatutTache::class)]
	#[ORM\JoinColumn(nullable: false)]
	private ?StatutTache $statut = null;

	#[ORM\Column(type: Types::DATE_MUTABLE)]
	private ?\DateTimeInterface $datePrevue = null;

	#[ORM\Column(type: "string", enumType: PenaliteEnum::class)]
	private PenaliteEnum $penalite = PenaliteEnum::AUCUNE;

	#[ORM\Column]
	private bool $estPartagee = false;

	#[ORM\Column(nullable: true)]
	private ?int $dureeReelle = null;

	#[ORM\ManyToMany(targetEntity: Utilisateur::class)]
	#[ORM\JoinTable(name: "tache_assignation")]
	private Collection $assignations;

	public function __construct()
	{
		$this->assignations = new ArrayCollection();
	}

	public function getId(): ?int
	{
		return $this->id;
	}

	public function getModeleTache(): ?ModeleTache
	{
		return $this->modeleTache;
	}

	public function setModeleTache(?ModeleTache $modeleTache): static
	{
		$this->modeleTache = $modeleTache;

		return $this;
	}

	public function getStatutTache(): ?StatutTache
	{
		return $this->statutTache;
	}

	public function setStatutTache(?StatutTache $statutTache): static
	{
		$this->statutTache = $statutTache;

		return $this;
	}

	public function getDatePrevue(): ?\DateTimeImmutable
	{
		return $this->datePrevue;
	}

	public function setDatePrevue(?\DateTimeImmutable $datePrevue): static
	{
		$this->datePrevue = $datePrevue;

		return $this;
	}

	public function isEstPartagee(): ?bool
	{
		return $this->estPartagee;
	}

	public function setEstPartagee(bool $estPartagee): static
	{
		$this->estPartagee = $estPartagee;

		return $this;
	}

	public function getDureeReelle(): ?int
	{
		return $this->dureeReelle;
	}

	public function setDureeReelle(?int $dureeReelle): static
	{
		$this->dureeReelle = $dureeReelle;

		return $this;
	}

	/**
	 * @return Collection<int, Utilisateur>
	 */
	public function getAssignations(): Collection
	{
		return $this->assignations;
	}

	public function addAssignation(Utilisateur $assignation): static
	{
		if (!$this->assignations->contains($assignation)) {
			$this->assignations->add($assignation);
		}

		return $this;
	}

	public function removeAssignation(Utilisateur $assignation): static
	{
		$this->assignations->removeElement($assignation);

		return $this;
	}

	public function getPenalite(): ?PenaliteEnum
	{
		return $this->penalite;
	}

	public function setPenalite(PenaliteEnum $penalite): static
	{
		$this->penalite = $penalite;

		return $this;
	}
}
