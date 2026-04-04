<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Article;
use App\Entity\ArticleDailyView;
use App\Entity\ArticleViewerLastCounted;
use App\Entity\User;
use App\Repository\ArticleDailyViewRepository;
use App\Repository\ArticleViewerLastCountedRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Incrémente le compteur de vues de l’article pour la date du jour, au plus une fois
 * toutes les 12 h par visiteur (même clé que le vote : compte connecté ou session).
 */
final class ArticleDayViewRecorder
{
    /** Délai minimum entre deux vues comptées pour le même visiteur sur le même article. */
    private const VIEW_COOLDOWN_SECONDS = 12 * 3600;

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ArticleDailyViewRepository $dailyViewRepository,
        private readonly ArticleViewerLastCountedRepository $viewerLastCountedRepository,
        private readonly RequestStack $requestStack,
        private readonly Security $security,
    ) {
    }

    public function recordArticleView(Article $article): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if (null === $request) {
            return;
        }

        $articleId = $article->getId();
        if (null === $articleId) {
            return;
        }

        $viewerKey = $this->buildViewerKey($request);
        $now = new \DateTimeImmutable();

        $lastRow = $this->viewerLastCountedRepository->findOneByArticleAndViewerKey($article, $viewerKey);
        if ($lastRow instanceof ArticleViewerLastCounted) {
            $previous = $lastRow->getLastCountedAt();
            if (null !== $previous) {
                $elapsed = $now->getTimestamp() - $previous->getTimestamp();
                if ($elapsed < self::VIEW_COOLDOWN_SECONDS) {
                    return;
                }
            }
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

        if (!$lastRow instanceof ArticleViewerLastCounted) {
            $lastRow = new ArticleViewerLastCounted();
            $lastRow->setArticle($article);
            $lastRow->setViewerKey($viewerKey);
            $this->entityManager->persist($lastRow);
        }
        $lastRow->setLastCountedAt($now);

        $this->entityManager->flush();
    }

    private function buildViewerKey(Request $request): string
    {
        $user = $this->security->getUser();
        if ($user instanceof User) {
            $id = $user->getId();
            if (null !== $id) {
                return 'user:'.$id;
            }
        }

        $session = $request->getSession();
        if (!$session->isStarted()) {
            $session->start();
        }

        return 'sess:'.$session->getId();
    }
}
