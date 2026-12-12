<?php
declare(strict_types=1);

namespace App\Entity;

use App\Enum\RoleEnum;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ORM\Table(name: "utilisateur")]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
	#[ORM\Id]
	#[ORM\GeneratedValue]
	#[ORM\Column]
	private ?int $id = null;

	#[ORM\Column(length: 50)]
	private ?string $prenom = null;

	#[ORM\Column(type: "string", enumType: RoleEnum::class)]
	private RoleEnum $role;

	#[ORM\Column(length: 255, nullable: true)]
	private ?string $password = null; // Pour les parents

	#[ORM\Column(length: 4, nullable: true)]
	private ?string $codePin = null; // Pour les enfants (hashé)

	#[ORM\Column(type: "decimal", precision: 8, scale: 2)]
	private string $soldeActuel = "0.00";

	public function getId(): ?int
	{
		return $this->id;
	}

	public function getPrenom(): ?string
	{
		return $this->prenom;
	}

	public function setPrenom(?string $prenom): static
	{
		$this->prenom = $prenom;

		return $this;
	}

	public function getRole(): ?RoleEnum
	{
		return $this->role;
	}

	public function setRole(RoleEnum $role): static
	{
		$this->role = $role;

		return $this;
	}

	public function getPassword(): ?string
	{
		return $this->password;
	}

	public function setPassword(?string $password): static
	{
		$this->password = $password;

		return $this;
	}

	public function getCodePin(): ?string
	{
		return $this->codePin;
	}

	public function setCodePin(?string $codePin): static
	{
		$this->codePin = $codePin;

		return $this;
	}

	public function getSoldeActuel(): ?string
	{
		return $this->soldeActuel;
	}

	public function setSoldeActuel(string $soldeActuel): static
	{
		$this->soldeActuel = $soldeActuel;

		return $this;
	}

	public function getRoles(): array
	{
		return [$this->role->value];
	}

	public function getUserIdentifier(): string
	{
		return $this->prenom;
	}

	public function eraseCredentials(): void
	{
		return;
	}
}
