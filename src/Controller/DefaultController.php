<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Article;
use App\Entity\User;
use App\Repository\ArticleDailyViewRepository;
use App\Form\UserProfileFormType;
use App\Repository\ArticleRepository;
use App\Repository\LexiconEntryRepository;
use App\Repository\UserRepository;
use App\Repository\UserVoteRepository;
use App\Repository\ScoringFactorRepository;
use App\Service\AvatarUrlResolver;
use App\Service\ProfileImageUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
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
        private readonly AvatarUrlResolver $avatarUrlResolver,
        private readonly ProfileImageUploader $profileImageUploader,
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

    #[Route('/user/{id<\d+>}', name: 'app_user_show', methods: ['GET', 'POST'])]
    public function userShow(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        Security $security,
    ): Response {
        $currentUser = $this->getUser();
        // Les super-admins sont exclus du « public » ; on charge quand même son propre compte pour le lien header / profil.
        if ($currentUser instanceof User && $currentUser->getId() === $id) {
            $profileUser = $this->userRepository->find($id);
        } else {
            $profileUser = $this->userRepository->findPublicById($id);
        }

        if (!$profileUser instanceof User) {
            throw $this->createNotFoundException();
        }

        $isOwnProfile = $currentUser instanceof User && $currentUser->getId() === $profileUser->getId();

        $profileForm = null;
        if ($isOwnProfile) {
            $emailBefore = (string) $profileUser->getEmail();
            $profileForm = $this->createForm(UserProfileFormType::class, $profileUser);
            $profileForm->handleRequest($request);

            if ($profileForm->isSubmitted() && $profileForm->isValid()) {
                $uploaded = $profileForm->get('profileImageFile')->getData();
                if ($uploaded instanceof UploadedFile) {
                    $oldFile = $profileUser->getImgProfil();
                    $uid = $profileUser->getId();
                    if (null !== $uid) {
                        $newName = $this->profileImageUploader->upload($uploaded, $uid);
                        $profileUser->setImgProfil($newName);
                        $this->profileImageUploader->deleteFile($oldFile);
                    }
                }

                $firstPwd = $profileForm->get('plainPassword')->get('first')->getData();
                $passwordValid = true;
                if (\is_string($firstPwd) && $firstPwd !== '') {
                    if (mb_strlen($firstPwd) < 8
                        || !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $firstPwd)) {
                        $profileForm->get('plainPassword')->get('first')->addError(
                            new FormError('Mot de passe : au moins 8 caractères, avec minuscule, majuscule, chiffre et caractère spécial.')
                        );
                        $passwordValid = false;
                    } else {
                        $profileUser->setPassword($passwordHasher->hashPassword($profileUser, $firstPwd));
                    }
                }

                if ($passwordValid) {
                    $entityManager->flush();
                    if ((string) $profileUser->getEmail() !== $emailBefore) {
                        $loginResponse = $security->login($profileUser, 'form_login', 'main');
                        if ($loginResponse instanceof Response) {
                            return $loginResponse;
                        }
                    }
                    $this->addFlash('success', 'Profil mis à jour.');

                    return $this->redirect($this->generateUrl('app_user_show', ['id' => $id]).'#parametres');
                }
            }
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
            'is_own_profile' => $isOwnProfile,
            'profile_form' => $profileForm,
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
                'avatar' => $this->avatarUrlResolver->resolve($u),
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
     * Top articles les plus vus aujourd’hui ; si aucune vue enregistrée pour la journée,
     * affichage des derniers articles publiés (hors breaking). Complète aussi si moins de $count entrées.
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

        $excludeForFallback = null !== $breakingId ? [$breakingId] : [];
        foreach ($picked as $a) {
            $id = $a->getId();
            if (null !== $id) {
                $excludeForFallback[] = $id;
            }
        }
        $excludeForFallback = array_values(array_unique(array_filter($excludeForFallback, static fn (int $id): bool => $id > 0)));

        if (\count($picked) < $count) {
            $more = $this->articleRepository->findLatestExcludingIds($excludeForFallback, $count - \count($picked));
            foreach ($more as $article) {
                if ($article instanceof Article) {
                    $picked[] = $article;
                }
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
