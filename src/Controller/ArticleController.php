<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Article;
use App\Repository\ArticleDailyViewRepository;
use App\Repository\ArticleRepository;
use App\Service\ArticleDayViewRecorder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ArticleController extends AbstractController
{
    #[Route('/actualites', name: 'app_articles_index', methods: ['GET'])]
    public function index(
        ArticleRepository $articleRepository,
        ArticleDailyViewRepository $articleDailyViewRepository,
    ): Response {
        $articles = $articleRepository->findAllOrderedByDateDesc();
        $viewCounts = $articleDailyViewRepository->getTotalViewCountsByArticleId();
        $hasAnyViews = \count($viewCounts) > 0 && array_sum($viewCounts) > 0;

        usort(
            $articles,
            static function (Article $a, Article $b) use ($viewCounts, $hasAnyViews): int {
                if ($hasAnyViews) {
                    $va = $viewCounts[$a->getId() ?? 0] ?? 0;
                    $vb = $viewCounts[$b->getId() ?? 0] ?? 0;
                    if ($va !== $vb) {
                        return $vb <=> $va;
                    }
                }
                $da = $a->getCreatedAt() ?? new \DateTimeImmutable('1970-01-01');
                $db = $b->getCreatedAt() ?? new \DateTimeImmutable('1970-01-01');

                return $db <=> $da;
            }
        );

        return $this->render('article/index.html.twig', [
            'articles' => $articles,
            'article_view_counts' => $viewCounts,
            'articles_sorted_by_views' => $hasAnyViews,
        ]);
    }

    #[Route('/article/{id<\d+>}', name: 'app_article_show')]
    public function show(
        int $id,
        ArticleRepository $articleRepository,
        ArticleDayViewRecorder $articleDayViewRecorder,
        ArticleDailyViewRepository $articleDailyViewRepository,
    ): Response {
        $article = $articleRepository->find($id);
        if (null === $article) {
            throw $this->createNotFoundException();
        }

        $articleDayViewRecorder->recordArticleView($article);
        $totalViews = $articleDailyViewRepository->getTotalViewCountForArticle($article);

        return $this->render('article/show.html.twig', [
            'article' => $article,
            'article_total_views' => $totalViews,
        ]);
    }
}
