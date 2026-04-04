<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ScoringFactorRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ScoringFactorRepository::class)]
#[ORM\Table(name: 'scoring_factor')]
#[ORM\Index(name: 'scoring_factor_sort_order_idx', columns: ['sort_order'])]
class ScoringFactor
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $title = '';

    #[ORM\Column(type: Types::TEXT)]
    private string $description = '';

    /** Pondération affichée (ex. 10 pour « 10 % »). */
    #[ORM\Column(options: ['unsigned' => true])]
    private int $weightPercent = 10;

    #[ORM\Column(options: ['unsigned' => true])]
    private int $sortOrder = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getWeightPercent(): int
    {
        return $this->weightPercent;
    }

    public function setWeightPercent(int $weightPercent): static
    {
        $this->weightPercent = $weightPercent;

        return $this;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function setSortOrder(int $sortOrder): static
    {
        $this->sortOrder = $sortOrder;

        return $this;
    }
}
