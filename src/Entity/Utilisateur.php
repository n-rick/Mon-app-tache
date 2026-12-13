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
	private ?string $motDePasse = null; // Pour les parents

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

	public function getMotDePasse(): ?string
	{
		return $this->motDePasse;
	}

	public function setMotDePasse(?string $motDePasse): static
	{
		$this->motDePasse = $motDePasse;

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

	/**
	 * @see UserInterface
	 */
	public function getUserIdentifier(): string
	{
		// Le prénom sert d'identifiant unique pour la connexion
		return (string) $this->prenom;
	}

	/**
	 * @see UserInterface
	 */
	public function getRoles(): array
	{
		// On retourne directement la valeur de l'Enum (ex: 'ROLE_PARENT')
		return [$this->role->value];
	}

	/**
	 * @see UserInterface
	 */
	public function eraseCredentials(): void
	{
		// Rien à faire ici car on ne stocke pas de mot de passe en clair
	}

	/**
	 * @see PasswordAuthenticatedUserInterface
	 */
	public function getPassword(): ?string
	{
		// Renvoie le mot de passe hashé pour les parents.
		// Pour les enfants, le mot de passe est null (ils utilisent le codePin).
		return $this->motDePasse;
	}
}
