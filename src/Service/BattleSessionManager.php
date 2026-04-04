<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

/**
 * Tournoi par duels en session : à chaque round, appariements aléatoires ;
 * seuls les vainqueurs (et éventuels exemptés) passent au round suivant jusqu’au champion.
 */
final class BattleSessionManager
{
    private const SESSION_KEY = 'pn_battle_v1';

    public function __construct(
        private readonly AvatarUrlResolver $avatarUrlResolver,
    ) {
    }

    public function ensureInitialized(SessionInterface $session, array $allPublicUserIds): void
    {
        $data = $session->get(self::SESSION_KEY);
        if ($this->isActiveBattle($data)) {
            return;
        }

        $this->initialize($session, $allPublicUserIds);
    }

    public function restart(SessionInterface $session): void
    {
        $session->remove(self::SESSION_KEY);
    }

    /**
     * @param list<int> $allPublicUserIds
     */
    public function initialize(SessionInterface $session, array $allPublicUserIds): void
    {
        $ids = array_values(array_unique(array_map(intval(...), $allPublicUserIds)));

        if (\count($ids) < 2) {
            $session->set(self::SESSION_KEY, [
                'status' => 'need_more_players',
            ]);

            return;
        }

        shuffle($ids);
        $this->startNewRound($session, $ids, 1);
    }

    public function recordVote(SessionInterface $session, int $winnerId): string
    {
        $data = $session->get(self::SESSION_KEY);
        if (!\is_array($data) || 'fighting' !== ($data['status'] ?? '')) {
            return 'no_active_duel';
        }

        $pairs = $data['pairs'] ?? [];
        $idx = (int) ($data['pair_index'] ?? 0);
        if (!isset($pairs[$idx]) || !\is_array($pairs[$idx])) {
            return 'invalid_duel';
        }

        $pair = $pairs[$idx];
        $a = (int) ($pair[0] ?? 0);
        $b = (int) ($pair[1] ?? 0);
        if ($winnerId !== $a && $winnerId !== $b) {
            return 'winner_not_in_duel';
        }

        $roundWinners = $data['round_winners'] ?? [];
        if (!\is_array($roundWinners)) {
            $roundWinners = [];
        }
        $roundWinners[] = $winnerId;
        ++$idx;

        $round = (int) ($data['round'] ?? 1);

        if ($idx >= \count($pairs)) {
            $nextPool = array_map(intval(...), $roundWinners);
            $this->startNewRound($session, $nextPool, $round + 1);

            return $this->voteOutcomeCode($session);
        }

        $session->set(self::SESSION_KEY, [
            'status' => 'fighting',
            'round' => $round,
            'pairs' => $pairs,
            'pair_index' => $idx,
            'round_winners' => $roundWinners,
        ]);

        return 'ok';
    }

    private function voteOutcomeCode(SessionInterface $session): string
    {
        $state = $session->get(self::SESSION_KEY);
        if (\is_array($state) && 'champion' === ($state['status'] ?? '')) {
            return 'ok_champion';
        }

        return 'ok';
    }

    /**
     * @return array<string, mixed>
     */
    public function buildViewModel(SessionInterface $session, UserRepository $userRepository): array
    {
        $data = $session->get(self::SESSION_KEY);
        if (!\is_array($data)) {
            return ['battle_status' => 'need_more_players'];
        }

        $status = (string) ($data['status'] ?? 'need_more_players');

        if ('need_more_players' === $status) {
            return ['battle_status' => 'need_more_players'];
        }

        if ('champion' === $status) {
            $cid = (int) ($data['champion_id'] ?? 0);
            $user = $cid > 0 ? $userRepository->findPublicById($cid) : null;

            return [
                'battle_status' => 'champion',
                'champion' => $this->mapUserRow($user, $userRepository),
                'last_round' => (int) ($data['last_round'] ?? 1),
            ];
        }

        if ('fighting' !== $status) {
            return ['battle_status' => 'need_more_players'];
        }

        $pairs = $data['pairs'] ?? [];
        $idx = (int) ($data['pair_index'] ?? 0);
        if (!isset($pairs[$idx]) || !\is_array($pairs[$idx])) {
            return ['battle_status' => 'need_more_players'];
        }

        $pair = $pairs[$idx];
        $idA = (int) ($pair[0] ?? 0);
        $idB = (int) ($pair[1] ?? 0);
        $ua = $userRepository->findPublicById($idA);
        $ub = $userRepository->findPublicById($idB);

        if (null === $ua || null === $ub) {
            return ['battle_status' => 'need_more_players'];
        }

        $round = (int) ($data['round'] ?? 1);
        $totalDuels = \count($pairs);
        $duelNum = $idx + 1;

        return [
            'battle_status' => 'fighting',
            'round' => $round,
            'duel_num' => $duelNum,
            'duels_in_round' => $totalDuels,
            'fighter_a' => $this->mapUserRow($ua, $userRepository),
            'fighter_b' => $this->mapUserRow($ub, $userRepository),
        ];
    }

    /**
     * @param list<int> $participantIds
     */
    private function startNewRound(SessionInterface $session, array $participantIds, int $roundNum): void
    {
        $participantIds = array_values(array_unique(array_map(intval(...), $participantIds)));

        if (1 === \count($participantIds)) {
            $session->set(self::SESSION_KEY, [
                'status' => 'champion',
                'champion_id' => $participantIds[0],
                'last_round' => max(1, $roundNum - 1),
            ]);

            return;
        }

        $built = $this->buildPairs($participantIds);
        $session->set(self::SESSION_KEY, [
            'status' => 'fighting',
            'round' => $roundNum,
            'pairs' => $built['pairs'],
            'pair_index' => 0,
            'round_winners' => $built['byes'],
        ]);
    }

    /**
     * @param list<int> $ids
     *
     * @return array{pairs: list<array{0: int, 1: int}>, byes: list<int>}
     */
    private function buildPairs(array $ids): array
    {
        $ids = array_values($ids);
        shuffle($ids);
        $byes = [];
        if (1 === \count($ids) % 2) {
            $byes[] = (int) array_pop($ids);
        }

        $pairs = [];
        for ($i = 0, $n = \count($ids); $i < $n; $i += 2) {
            $pairs[] = [(int) $ids[$i], (int) $ids[$i + 1]];
        }

        return ['pairs' => $pairs, 'byes' => $byes];
    }

    private function isActiveBattle(mixed $data): bool
    {
        if (!\is_array($data)) {
            return false;
        }

        return \in_array($data['status'] ?? '', ['fighting', 'champion'], true);
    }

    /**
     * @return array{id: int, displayName: string, avatar: string, rank: int}|null
     */
    private function mapUserRow(?\App\Entity\User $user, UserRepository $userRepository): ?array
    {
        if (null === $user) {
            return null;
        }

        $id = $user->getId();
        if (null === $id) {
            return null;
        }

        return [
            'id' => $id,
            'displayName' => $user->getDisplayName(),
            'avatar' => $this->avatarUrlResolver->resolve($user),
            'rank' => $userRepository->computeLeaderboardRank($user),
        ];
    }
}
