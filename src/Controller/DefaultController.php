<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Classmate;
use App\Repository\ClassmateRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DefaultController extends AbstractController
{
    private const LEADERBOARD_VISIBLE_INITIAL = 10;

    private const LEADERBOARD_MAX = 50;

    public function __construct(
        private readonly ClassmateRepository $classmateRepository,
    ) {
    }

    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        $classmates = $this->classmateRepository->findTopByScore(self::LEADERBOARD_MAX);

        return $this->render('home/index.html.twig', [
            'leaderboard' => $this->mapClassmatesToLeaderboard($classmates),
            'leaderboard_initial_visible' => self::LEADERBOARD_VISIBLE_INITIAL,
        ]);
    }

    #[Route('/user/{id<\d+>}', name: 'app_user_show')]
    public function userShow(int $id): Response
    {
        $classmate = $this->classmateRepository->find($id);
        if (!$classmate instanceof Classmate) {
            throw $this->createNotFoundException();
        }

        return $this->render('user/show.html.twig', [
            'classmate' => $classmate,
            'rank' => $this->classmateRepository->computeLeaderboardRank($classmate),
        ]);
    }

    /**
     * @param list<Classmate> $classmates
     *
     * @return list<array{
     *     id: int,
     *     rank: int,
     *     name: string,
     *     handle: string,
     *     avatar: string,
     *     score: int,
     *     hot: bool,
     *     is_protagonist: bool
     * }>
     */
    private function mapClassmatesToLeaderboard(array $classmates): array
    {
        $out = [];
        $rank = 1;

        foreach ($classmates as $c) {
            $id = $c->getId();
            if (null === $id) {
                continue;
            }

            $out[] = [
                'id' => $id,
                'rank' => $rank,
                'name' => trim(($c->getFirstName() ?? '').' '.($c->getLastName() ?? '')),
                'handle' => $this->handleFromEmail($c->getEmail() ?? ''),
                'avatar' => 'https://i.pravatar.cc/150?u='.rawurlencode((string) $id),
                'score' => $c->getScore() ?? 0,
                'hot' => false,
                'is_protagonist' => 1 === $rank,
            ];
            ++$rank;
        }

        return $out;
    }

    private function handleFromEmail(string $email): string
    {
        $email = trim($email);
        if ('' === $email) {
            return '@classmate';
        }

        $local = explode('@', $email, 2)[0];

        return '@'.('' !== $local ? $local : 'classmate');
    }
}
