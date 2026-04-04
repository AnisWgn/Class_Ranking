<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\MediaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MediaRepository::class)]
class Media
{
    private const PUBLIC_UPLOAD_PREFIX = 'uploads/articles/';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Nom du fichier sous public/uploads/articles/ (upload local), ou null si l’image est uniquement distante. */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fileName = null;

    /** URL absolue (http/https) vers une image hébergée ailleurs ; ignorée si un fichier local est défini. */
    #[ORM\Column(length: 2048, nullable: true)]
    private ?string $remoteUrl = null;

    #[ORM\ManyToOne(inversedBy: 'media')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Article $article = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    public function setFileName(?string $fileName): static
    {
        $this->fileName = $fileName;

        return $this;
    }

    public function getRemoteUrl(): ?string
    {
        return $this->remoteUrl;
    }

    public function setRemoteUrl(?string $remoteUrl): static
    {
        $this->remoteUrl = $remoteUrl;

        return $this;
    }

    public function usesRemoteUrlOnly(): bool
    {
        $u = $this->remoteUrl;

        return null !== $u && '' !== trim($u);
    }

    /**
     * Chemin relatif pour asset() (upload local) ou URL absolue (image distante).
     */
    public function getPublicWebPath(): string
    {
        $file = $this->fileName;
        if (null !== $file && '' !== trim($file)) {
            return self::PUBLIC_UPLOAD_PREFIX.ltrim($file, '/');
        }
        $remote = $this->remoteUrl;

        return null !== $remote && '' !== trim($remote) ? trim($remote) : '';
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
}
