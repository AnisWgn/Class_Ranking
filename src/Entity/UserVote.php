<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\UserVoteRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserVoteRepository::class)]
#[ORM\Table(name: 'user_vote')]
#[ORM\Index(name: 'user_vote_created_idx', columns: ['created_at'])]
#[ORM\Index(name: 'user_vote_voter_target_idx', columns: ['voter_key', 'user_id'])]
class UserVote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    /** true = oui, false = non */
    #[ORM\Column(options: ['default' => true])]
    private bool $positive = true;

    /** Null ou vide à l’affichage = Anonyme */
    #[ORM\Column(length: 80, nullable: true)]
    private ?string $voterDisplayName = null;

    /**
     * Identifiant stable du votant : user:{id} si connecté, sinon sess:{id de session PHP}.
     */
    #[ORM\Column(length: 128)]
    private string $voterKey = '';

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private ?\DateTimeImmutable $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function isPositive(): bool
    {
        return $this->positive;
    }

    public function setPositive(bool $positive): static
    {
        $this->positive = $positive;

        return $this;
    }

    public function getVoterDisplayName(): ?string
    {
        return $this->voterDisplayName;
    }

    public function setVoterDisplayName(?string $voterDisplayName): static
    {
        $this->voterDisplayName = $voterDisplayName;

        return $this;
    }

    public function getVoterKey(): string
    {
        return $this->voterKey;
    }

    public function setVoterKey(string $voterKey): static
    {
        $this->voterKey = $voterKey;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
