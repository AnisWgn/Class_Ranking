<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Article;
use App\Entity\User;
use App\Repository\ArticleDailyViewRepository;
use App\Repository\ArticleRepository;
use App\Repository\LexiconEntryRepository;
use App\Repository\UserRepository;
use App\Repository\UserVoteRepository;
use App\Repository\ScoringFactorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DefaultController extends AbstractController
{
    private const LEADERBOARD_VISIBLE_INITIAL = 10;

    private const LEADERBOARD_MAX = 50;

    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly ArticleRepository $articleRepository,
        private readonly ArticleDailyViewRepository $articleDailyViewRepository,
        private readonly ScoringFactorRepository $scoringFactorRepository,
        private readonly LexiconEntryRepository $lexiconEntryRepository,
        private readonly UserVoteRepository $userVoteRepository,
    ) {
    }

    private const LEXICON_PER_PAGE = 15;

    #[Route('/lexique', name: 'app_lexicon')]
    public function lexicon(Request $request): Response
    {
        $q = trim((string) $request->query->get('q', ''));
        $page = max(1, (int) $request->query->get('page', 1));

        $result = $this->lexiconEntryRepository->findPaginated($page, self::LEXICON_PER_PAGE, $q);

        return $this->render('lexicon/index.html.twig', [
            'lexicon_entries' => $result['items'],
            'lexicon_total' => $result['total'],
            'lexicon_page' => $result['page'],
            'lexicon_last_page' => $result['lastPage'],
            'lexicon_q' => $q,
            'lexicon_per_page' => self::LEXICON_PER_PAGE,
        ]);
    }

    #[Route('/regle', name: 'app_rules')]
    public function rules(): Response
    {
        return $this->render('rules/index.html.twig', [
            'scoring_factors' => $this->scoringFactorRepository->findAllOrderedBySortOrder(),
        ]);
    }

    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        $rankedUsers = $this->userRepository->findTopByScoreForLeaderboard(self::LEADERBOARD_MAX);
        $leaderboard = $this->mapUsersToLeaderboard($rankedUsers);
        $movers = $this->pickTopMovers($leaderboard);
        $breaking = $this->articleRepository->findCurrentBreaking();
        $breakingHero = $breaking instanceof Article ? $this->mapBreakingHero($breaking) : null;
        $trendingArticles = $this->buildTrendingLandingCards(3, $breaking);

        return $this->render('home/index.html.twig', [
            'leaderboard' => $leaderboard,
            'leaderboard_initial_visible' => self::LEADERBOARD_VISIBLE_INITIAL,
            'movers_risers' => $movers['risers'],
            'movers_drops' => $movers['drops'],
            'breaking_hero' => $breakingHero,
            'trending_articles' => $trendingArticles,
        ]);
    }

    #[Route('/user/{id<\d+>}', name: 'app_user_show')]
    public function userShow(int $id): Response
    {
        $profileUser = $this->userRepository->findPublicById($id);
        if (null === $profileUser) {
            throw $this->createNotFoundException();
        }

        $rank = $this->userRepository->computeLeaderboardRank($profileUser);
        $previousRank = $profileUser->getPreviousRank();
        $rankDelta = null !== $previousRank ? $previousRank - $rank : null;
        $profileId = $profileUser->getId();
        $voteTotals = null !== $profileId
            ? $this->userVoteRepository->countPositiveNegativeForTargetUser($profileId)
            : ['positive' => 0, 'negative' => 0];

        return $this->render('user/show.html.twig', [
            'profile_user' => $profileUser,
            'rank' => $rank,
            'rank_delta' => $rankDelta,
            'is_protagonist' => 1 === $rank,
            'is_hot' => null !== $rankDelta && $rankDelta >= 3,
            'vote_up' => $voteTotals['positive'],
            'vote_down' => $voteTotals['negative'],
        ]);
    }

    /**
     * @param list<User> $users
     *
     * @return list<array{
     *     id: int,
     *     rank: int,
     *     name: string,
     *     handle: string,
     *     avatar: string,
     *     score: int,
     *     rank_change: int,
     *     hot: bool,
     *     is_protagonist: bool
     * }>
     */
    private function mapUsersToLeaderboard(array $users): array
    {
        $out = [];
        $rank = 1;

        foreach ($users as $u) {
            $id = $u->getId();
            if (null === $id) {
                continue;
            }

            $prev = $u->getPreviousRank();
            $rankChange = null !== $prev ? $prev - $rank : 0;

            $out[] = [
                'id' => $id,
                'rank' => $rank,
                'name' => $u->getDisplayName(),
                'handle' => $this->handleFromEmail($u->getEmail() ?? ''),
                'avatar' => 'https://i.pravatar.cc/150?u='.rawurlencode((string) $id),
                'score' => $u->getScore(),
                'rank_change' => $rankChange,
                'hot' => $rankChange >= 3,
                'is_protagonist' => 1 === $rank,
            ];
            ++$rank;
        }

        return $out;
    }

    /**
     * @param list<array{rank_change: int, ...}> $leaderboard
     *
     * @return array{risers: list<array<string, mixed>>, drops: list<array<string, mixed>>}
     */
    private function pickTopMovers(array $leaderboard): array
    {
        $risers = array_values(array_filter($leaderboard, static fn (array $u): bool => ($u['rank_change'] ?? 0) > 0));
        usort($risers, static fn (array $a, array $b): int => $b['rank_change'] <=> $a['rank_change']);
        $risers = array_slice($risers, 0, 2);

        $drops = array_values(array_filter($leaderboard, static fn (array $u): bool => ($u['rank_change'] ?? 0) < 0));
        usort($drops, static fn (array $a, array $b): int => $a['rank_change'] <=> $b['rank_change']);
        $drops = array_slice($drops, 0, 2);

        return ['risers' => $risers, 'drops' => $drops];
    }

    private function handleFromEmail(string $email): string
    {
        $email = trim($email);
        if ('' === $email) {
            return '@user';
        }

        $local = explode('@', $email, 2)[0];

        return '@'.('' !== $local ? $local : 'user');
    }

    /**
     * @return array{
     *     id: int|null,
     *     title: string,
     *     description: string,
     *     images: list<string>,
     *     image_count: int,
     *     publishedAt: \DateTimeImmutable|null
     * }
     */
    private function mapBreakingHero(Article $article): array
    {
        $images = [];
        foreach ($article->getMedia() as $medium) {
            $path = $medium->getPublicWebPath();
            if ('' !== $path) {
                $images[] = $path;
            }
        }

        $images = array_slice($images, 0, 4);

        $id = $article->getId();

        return [
            'id' => $id,
            'title' => $article->getTitle() ?? '',
            'description' => $article->getDescription() ?? '',
            'images' => $images,
            'image_count' => \count($images),
            'publishedAt' => $article->getCreatedAt(),
        ];
    }

    /**
     * Top articles les plus vus aujourd’hui uniquement (pas de remplissage avec d’autres articles).
     * L’article breaking du hero est exclu.
     *
     * @return list<array{id: int|null, title: string, image: string|null, rank: int, read: string, url: string}>
     */
    private function buildTrendingLandingCards(int $count, ?Article $currentBreaking): array
    {
        $today = new \DateTimeImmutable('today');
        $breakingId = $currentBreaking?->getId();

        $candidates = $this->articleDailyViewRepository->findTopArticlesForDay($today, 20);
        $picked = [];
        foreach ($candidates as $article) {
            if (!$article instanceof Article) {
                continue;
            }
            $aid = $article->getId();
            if (null !== $breakingId && $aid === $breakingId) {
                continue;
            }
            $picked[] = $article;
            if (\count($picked) >= $count) {
                break;
            }
        }

        $out = [];
        $rank = 1;
        foreach (array_slice($picked, 0, $count) as $article) {
            $out[] = $this->mapArticleTrendCard($article, $rank);
            ++$rank;
        }

        return $out;
    }

    /**
     * @return array{id: int|null, title: string, image: string|null, rank: int, read: string, url: string}
     */
    private function mapArticleTrendCard(Article $article, int $rank): array
    {
        $id = $article->getId();
        $image = null;
        foreach ($article->getMedia() as $medium) {
            $path = $medium->getPublicWebPath();
            if ('' !== $path) {
                $image = $path;
                break;
            }
        }

        $chars = mb_strlen(strip_tags($article->getDescription() ?? ''));
        $readMin = max(1, (int) ceil($chars / 1200));

        return [
            'id' => $id,
            'title' => $article->getTitle() ?? '',
            'image' => $image,
            'rank' => $rank,
            'read' => $readMin.' min',
            'url' => null !== $id ? $this->generateUrl('app_article_show', ['id' => $id]) : '#',
        ];
    }
}
