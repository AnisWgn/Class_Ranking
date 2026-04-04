<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\SiteSearchService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SearchController extends AbstractController
{
    #[Route('/recherche', name: 'app_search', methods: ['GET'])]
    public function index(Request $request, SiteSearchService $siteSearchService): Response
    {
        $payload = $siteSearchService->search($request->query->getString('q'));

        return $this->render('search/index.html.twig', $payload);
    }

    #[Route('/recherche/api', name: 'app_search_api', methods: ['GET'])]
    public function api(Request $request, SiteSearchService $siteSearchService): JsonResponse
    {
        return $this->json($siteSearchService->search($request->query->getString('q')));
    }
}
