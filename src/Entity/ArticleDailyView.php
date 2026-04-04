<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ArticleDailyViewRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Compteur de vues par article et par jour (calendrier).
 * À minuit, les lignes du « nouveau jour » repartent de zéro (nouvelles lignes).
 */
#[ORM\Entity(repositoryClass: ArticleDailyViewRepository::class)]
#[ORM\Table(name: 'article_daily_view')]
#[ORM\UniqueConstraint(name: 'article_daily_view_article_date', columns: ['article_id', 'stat_date'])]
class ArticleDailyView
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Article $article = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $statDate = null;

    #[ORM\Column(options: ['unsigned' => true])]
    private int $viewCount = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getArticle(): ?Article
    {
        return $this->article;
    }

    public function setArticle(?Article $article): static
    {
        $this->article = $article;

        return $this;
    }

    public function getStatDate(): ?\DateTimeImmutable
    {
        return $this->statDate;
    }

    public function setStatDate(\DateTimeImmutable $statDate): static
    {
        $this->statDate = $statDate;

        return $this;
    }

    public function getViewCount(): int
    {
        return $this->viewCount;
    }

    public function setViewCount(int $viewCount): static
    {
        $this->viewCount = $viewCount;

        return $this;
    }
}
