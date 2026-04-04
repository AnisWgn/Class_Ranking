<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ArticleViewerLastCountedRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Dernière fois qu’une vue a été comptabilisée pour (article, visiteur).
 * Même logique de clé que le vote : user:{id} ou sess:{sessionId}.
 */
#[ORM\Entity(repositoryClass: ArticleViewerLastCountedRepository::class)]
#[ORM\Table(name: 'article_viewer_last_counted')]
#[ORM\UniqueConstraint(name: 'article_viewer_last_counted_article_key', columns: ['article_id', 'viewer_key'])]
class ArticleViewerLastCounted
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Article $article = null;

    #[ORM\Column(length: 128)]
    private string $viewerKey = '';

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private ?\DateTimeImmutable $lastCountedAt = null;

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

    public function getViewerKey(): string
    {
        return $this->viewerKey;
    }

    public function setViewerKey(string $viewerKey): static
    {
        $this->viewerKey = $viewerKey;

        return $this;
    }

    public function getLastCountedAt(): ?\DateTimeImmutable
    {
        return $this->lastCountedAt;
    }

    public function setLastCountedAt(\DateTimeImmutable $lastCountedAt): static
    {
        $this->lastCountedAt = $lastCountedAt;

        return $this;
    }
}
