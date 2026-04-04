<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Entity\UserVote;
use App\Repository\UserRepository;
use App\Repository\UserVoteRepository;
use App\Service\AvatarUrlResolver;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class VoteController extends AbstractController
{
    private const VOTER_NAME_MAX = 80;

    private const RECENT_PER_USER_LIMIT = 20;

    /** Délai minimum entre deux votes distincts sur la même personne (sinon le précédent est remplacé). */
    private const VOTE_COOLDOWN_SECONDS = 12 * 3600;

    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly UserVoteRepository $userVoteRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly AvatarUrlResolver $avatarUrlResolver,
    ) {
    }

    #[Route('/vote', name: 'app_vote', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            return $this->processVote($request);
        }

        $data = $this->buildVotePageData();

        return $this->render('vote/index.html.twig', [
            'vote_user_rows' => $data['rows'],
            'votes_for_target' => $data['votesForTarget'],
            'open_user_id' => max(0, (int) $request->query->get('open', 0)),
        ]);
    }

    /**
     * @return array{rows: list<array{id: int, displayName: string, avatar: string, rank: int}>, votesForTarget: array<int, list>}
     */
    private function buildVotePageData(): array
    {
        $byScore = $this->userRepository->findAllPublicOrderedByScore();
        $rankById = [];
        $rank = 1;
        foreach ($byScore as $u) {
            $id = $u->getId();
            if (null !== $id) {
                $rankById[$id] = $rank;
                ++$rank;
            }
        }

        $voteUsers = $this->userRepository->findAllOrderedByNameForVote();
        $votesForTarget = [];
        $rows = [];

        foreach ($voteUsers as $u) {
            $id = $u->getId();
            if (null === $id) {
                continue;
            }

            $votesForTarget[$id] = $this->userVoteRepository->findRecentForTargetUser($id, self::RECENT_PER_USER_LIMIT);

            $rows[] = [
                'id' => $id,
                'displayName' => $u->getDisplayName(),
                'avatar' => $this->avatarUrlResolver->resolve($u),
                'rank' => $rankById[$id] ?? 0,
            ];
        }

        return ['rows' => $rows, 'votesForTarget' => $votesForTarget];
    }

    private function processVote(Request $request): Response
    {
        $userIdEarly = max(0, $request->request->getInt('user_id'));
        $returnProfile = 'profile' === $request->request->getString('_return_to');

        $redirectOnFail = function () use ($returnProfile, $userIdEarly): Response {
            if ($returnProfile && $userIdEarly > 0) {
                return $this->redirectToRoute('app_user_show', ['id' => $userIdEarly]);
            }

            return $this->redirectToRoute('app_vote');
        };

        $token = $request->request->getString('_token');
        if (!$this->isCsrfTokenValid('user_vote', $token)) {
            $this->addFlash('error', 'Session expirée ou jeton invalide. Réessaie.');

            return $redirectOnFail();
        }

        $userId = $request->request->getInt('user_id');
        if ($userId <= 0) {
            $this->addFlash('error', 'Profil invalide.');

            return $redirectOnFail();
        }

        $target = $this->userRepository->findPublicById($userId);
        if (!$target instanceof User) {
            $this->addFlash('error', 'Ce profil n’existe pas ou n’est pas disponible au vote.');

            return $redirectOnFail();
        }

        $positiveRaw = $request->request->get('positive');
        if ('1' !== $positiveRaw && '0' !== $positiveRaw && 1 !== $positiveRaw && 0 !== $positiveRaw) {
            $this->addFlash('error', 'Choisis une des deux options.');

            return $redirectOnFail();
        }

        $positive = '1' === (string) $positiveRaw || 1 === $positiveRaw;

        $name = trim($request->request->getString('voter_name'));
        if (mb_strlen($name) > self::VOTER_NAME_MAX) {
            $name = mb_substr($name, 0, self::VOTER_NAME_MAX);
        }

        $name = '' === $name ? null : $name;

        $voterKey = $this->buildVoterKey($request);
        $latest = $this->userVoteRepository->findLatestByVoterKeyAndTargetUser($voterKey, $userId);
        $now = new \DateTimeImmutable();
        $replaced = false;

        if (null !== $latest && null !== $latest->getCreatedAt()) {
            $elapsed = $now->getTimestamp() - $latest->getCreatedAt()->getTimestamp();
            if ($elapsed < self::VOTE_COOLDOWN_SECONDS) {
                $this->entityManager->remove($latest);
                $replaced = true;
            }
        }

        $vote = (new UserVote())
            ->setUser($target)
            ->setPositive($positive)
            ->setVoterDisplayName($name)
            ->setVoterKey($voterKey)
            ->setCreatedAt($now);

        $this->entityManager->persist($vote);
        $this->entityManager->flush();

        if ($replaced) {
            $this->addFlash('success', 'Vote mis à jour pour '.$target->getDisplayName().' : tu avais déjà voté sur ce profil il y a moins de 12 h — l’ancien vote a été remplacé.');
        } else {
            $this->addFlash('success', 'Vote enregistré pour '.$target->getDisplayName().'.');
        }

        if ('profile' === $request->request->getString('_return_to')) {
            return $this->redirectToRoute('app_user_show', ['id' => $userId]);
        }

        return $this->redirectToRoute('app_vote', ['open' => $userId]);
    }

    private function buildVoterKey(Request $request): string
    {
        $user = $this->getUser();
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
