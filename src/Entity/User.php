<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\Index(name: 'user_score_idx', columns: ['score'])]
#[UniqueEntity(fields: ['email'], message: 'Un compte existe déjà avec cet e-mail.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    public const ROLE_USER = 'ROLE_USER';

    public const ROLE_ADMIN = 'ROLE_ADMIN';

    public const ROLE_SUPER_ADMIN = 'ROLE_SUPER_ADMIN';

    /** Avatar affiché lorsqu’aucune photo personnalisée n’est enregistrée. */
    public const DEFAULT_AVATAR_URL = 'https://avatars.githubusercontent.com/u/184126655?s=400&v=4';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Email]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private string $firstName = '';

    #[ORM\Column(length: 255)]
    private string $lastName = '';

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $birthDate = null;

    #[ORM\Column(length: 255)]
    private string $gender = '';

    #[ORM\Column(type: Types::TEXT)]
    private string $bio = '';

    /** Nom de fichier sous public/uploads/profiles/ (photo de profil). */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imgProfil = null;

    #[ORM\Column]
    private int $score = 0;

    /** Rang au dernier point de comparaison (plus grand = plus bas). Null = pas d’historique. */
    #[ORM\Column(nullable: true)]
    private ?int $previousRank = null;

    /**
     * @var list<string>
     */
    #[ORM\Column(type: Types::JSON)]
    private array $roles = [];

    #[ORM\Column]
    private ?string $password = null;

    /**
     * Dernier mot de passe saisi en clair dans l’admin, uniquement lorsqu’un super admin enregistre.
     * Stockage sensible : à utiliser en connaissance de cause.
     */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $passwordPlainSnapshot = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $lastLoginAt = null;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $lastLoginIp = null;

    /** Non persisté : saisie admin uniquement (hashé vers {@see $password}). */
    private ?string $plainPassword = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    /**
     * Nom affiché au classement : prénom + nom, sinon partie locale de l’e-mail.
     */
    public function getDisplayName(): string
    {
        $n = trim($this->firstName.' '.$this->lastName);
        if ('' !== $n) {
            return $n;
        }

        $email = (string) $this->email;
        if ('' === $email) {
            return 'Utilisateur';
        }

        $local = explode('@', $email, 2)[0];

        return '' !== $local ? $local : 'Utilisateur';
    }

    public function getBirthDate(): ?\DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTimeImmutable $birthDate): static
    {
        $this->birthDate = $birthDate;

        return $this;
    }

    public function getGender(): string
    {
        return $this->gender;
    }

    public function setGender(string $gender): static
    {
        $this->gender = $gender;

        return $this;
    }

    public function getBio(): string
    {
        return $this->bio;
    }

    public function setBio(string $bio): static
    {
        $this->bio = $bio;

        return $this;
    }

    public function getImgProfil(): ?string
    {
        return $this->imgProfil;
    }

    public function setImgProfil(?string $imgProfil): static
    {
        if (null === $imgProfil || '' === trim($imgProfil)) {
            $this->imgProfil = null;
        } else {
            $this->imgProfil = basename($imgProfil);
        }

        return $this;
    }

    /**
     * URL distante par défaut ou chemin relatif pour asset() (uploads/profiles/…).
     */
    public function getAvatarPublicReference(): string
    {
        if (null !== $this->imgProfil && '' !== trim($this->imgProfil)) {
            return 'uploads/profiles/'.$this->imgProfil;
        }

        return self::DEFAULT_AVATAR_URL;
    }

    public function getScore(): int
    {
        return $this->score;
    }

    public function setScore(int $score): static
    {
        $this->score = $score;

        return $this;
    }

    public function getPreviousRank(): ?int
    {
        return $this->previousRank;
    }

    public function setPreviousRank(?int $previousRank): static
    {
        $this->previousRank = $previousRank;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = self::ROLE_USER;

        return array_values(array_unique($roles));
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * Rôles tels qu’en base (sans ajout automatique de ROLE_USER).
     *
     * @return list<string>
     */
    public function getStoredRoles(): array
    {
        return $this->roles;
    }

    public function hasStoredSuperAdminRole(): bool
    {
        return \in_array(self::ROLE_SUPER_ADMIN, $this->roles, true);
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(?string $plainPassword): static
    {
        $this->plainPassword = $plainPassword;

        return $this;
    }

    public function getPasswordPlainSnapshot(): ?string
    {
        return $this->passwordPlainSnapshot;
    }

    public function setPasswordPlainSnapshot(?string $passwordPlainSnapshot): static
    {
        $this->passwordPlainSnapshot = $passwordPlainSnapshot;

        return $this;
    }

    public function getLastLoginAt(): ?\DateTimeImmutable
    {
        return $this->lastLoginAt;
    }

    public function setLastLoginAt(?\DateTimeImmutable $lastLoginAt): static
    {
        $this->lastLoginAt = $lastLoginAt;

        return $this;
    }

    public function getLastLoginIp(): ?string
    {
        return $this->lastLoginIp;
    }

    public function setLastLoginIp(?string $lastLoginIp): static
    {
        $this->lastLoginIp = $lastLoginIp;

        return $this;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
    }
}
