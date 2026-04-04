<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;
use App\Entity\UserVote;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserVote>
 */
class UserVoteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserVote::class);
    }

    /**
     * @return list<UserVote>
     */
    public function findRecent(int $limit = 30): array
    {
        $limit = max(1, min(100, $limit));

        return $this->createQueryBuilder('v')
            ->addSelect('u')
            ->join('v.user', 'u')
            ->orderBy('v.createdAt', 'DESC')
            ->addOrderBy('v.id', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Derniers votes dont la cible est cet utilisateur (votes « sur » ce profil).
     *
     * @return list<UserVote>
     */
    public function findRecentForTargetUser(int $targetUserId, int $limit = 20): array
    {
        $limit = max(1, min(50, $limit));
        $ref = $this->getEntityManager()->getReference(User::class, $targetUserId);

        return $this->createQueryBuilder('v')
            ->where('v.user = :target')
            ->setParameter('target', $ref)
            ->orderBy('v.createdAt', 'DESC')
            ->addOrderBy('v.id', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Dernier vote du même votant (clé session / compte) sur ce profil cible.
     */
    public function findLatestByVoterKeyAndTargetUser(string $voterKey, int $targetUserId): ?UserVote
    {
        $ref = $this->getEntityManager()->getReference(User::class, $targetUserId);

        return $this->createQueryBuilder('v')
            ->where('v.voterKey = :vk')
            ->andWhere('v.user = :target')
            ->setParameter('vk', $voterKey)
            ->setParameter('target', $ref)
            ->orderBy('v.createdAt', 'DESC')
            ->addOrderBy('v.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return array{positive: int, negative: int}
     */
    public function countPositiveNegativeForTargetUser(int $targetUserId): array
    {
        $ref = $this->getEntityManager()->getReference(User::class, $targetUserId);

        $positive = (int) $this->createQueryBuilder('v')
            ->select('COUNT(v.id)')
            ->where('v.user = :target')
            ->andWhere('v.positive = true')
            ->setParameter('target', $ref)
            ->getQuery()
            ->getSingleScalarResult();

        $negative = (int) $this->createQueryBuilder('v')
            ->select('COUNT(v.id)')
            ->where('v.user = :target')
            ->andWhere('v.positive = false')
            ->setParameter('target', $ref)
            ->getQuery()
            ->getSingleScalarResult();

        return ['positive' => $positive, 'negative' => $negative];
    }
}
