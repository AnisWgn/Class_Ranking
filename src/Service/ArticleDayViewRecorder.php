<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Article;
use App\Entity\ArticleDailyView;
use App\Repository\ArticleDailyViewRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Incrémente le compteur de vues de l’article pour la date du jour (fuseau PHP par défaut).
 */
final class ArticleDayViewRecorder
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ArticleDailyViewRepository $dailyViewRepository,
    ) {
    }

    public function recordArticleView(Article $article): void
    {
        $articleId = $article->getId();
        if (null === $articleId) {
            return;
        }

        $today = new \DateTimeImmutable('today');

        $stat = $this->dailyViewRepository->findOneByArticleAndDate($article, $today);
        if (!$stat instanceof ArticleDailyView) {
            $stat = new ArticleDailyView();
            $stat->setArticle($article);
            $stat->setStatDate($today);
            $stat->setViewCount(0);
            $this->entityManager->persist($stat);
        }

        $stat->setViewCount($stat->getViewCount() + 1);
        $this->entityManager->flush();
    }
}
