<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ArticleRepository;
use App\Service\ArticleDayViewRecorder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ArticleController extends AbstractController
{
    #[Route('/article/{id<\d+>}', name: 'app_article_show')]
    public function show(int $id, ArticleRepository $articleRepository, ArticleDayViewRecorder $articleDayViewRecorder): Response
    {
        $article = $articleRepository->find($id);
        if (null === $article) {
            throw $this->createNotFoundException();
        }

        $articleDayViewRecorder->recordArticleView($article);

        return $this->render('article/show.html.twig', [
            'article' => $article,
        ]);
    }
}
