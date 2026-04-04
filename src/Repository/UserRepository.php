<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    /**
     * Utilisateurs visibles au classement / votes : hors super admin.
     */
    public function createPublicRankingQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('u')
            ->where('u.roles NOT LIKE :superRole')
            ->setParameter('superRole', '%'.User::ROLE_SUPER_ADMIN.'%');
    }

    /**
     * @return list<User>
     */
    public function findTopByScoreForLeaderboard(int $limit): array
    {
        return $this->createPublicRankingQueryBuilder()
            ->orderBy('u.score', 'DESC')
            ->addOrderBy('u.id', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Tous les comptes publics, ordre classement (pour calculer le rang affiché sur la page vote).
     *
     * @return list<User>
     */
    public function findAllPublicOrderedByScore(): array
    {
        return $this->createPublicRankingQueryBuilder()
            ->orderBy('u.score', 'DESC')
            ->addOrderBy('u.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<User>
     */
    public function findAllOrderedByNameForVote(): array
    {
        return $this->createPublicRankingQueryBuilder()
            ->orderBy('u.lastName', 'ASC')
            ->addOrderBy('u.firstName', 'ASC')
            ->addOrderBy('u.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Identifiants de tous les comptes publics (hors super admin), pour tirages / tournois.
     *
     * @return list<int>
     */
    public function findAllPublicUserIds(): array
    {
        $raw = $this->createPublicRankingQueryBuilder()
            ->select('u.id')
            ->orderBy('u.id', 'ASC')
            ->getQuery()
            ->getSingleColumnResult();

        return array_map(intval(...), $raw);
    }

    /**
     * Recherche textuelle sur prénom, nom et e-mail (comptes publics uniquement).
     *
     * @return list<User>
     */
    public function searchPublicUsers(string $query, int $limit = 10): array
    {
        $limit = max(1, min(30, $limit));
        $needle = mb_strtolower(trim($query));
        if ('' === $needle) {
            return [];
        }

        $pat = '%'.addcslashes($needle, '%_\\').'%';

        return $this->createPublicRankingQueryBuilder()
            ->andWhere(
                'LOWER(u.firstName) LIKE :p OR LOWER(u.lastName) LIKE :p OR LOWER(CONCAT(u.firstName, CONCAT(\' \', u.lastName))) LIKE :p OR LOWER(u.email) LIKE :p'
            )
            ->setParameter('p', $pat)
            ->orderBy('u.score', 'DESC')
            ->addOrderBy('u.id', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findPublicById(int $id): ?User
    {
        $user = $this->find($id);
        if (!$user instanceof User) {
            return null;
        }
        if ($user->hasStoredSuperAdminRole()) {
            return null;
        }

        return $user;
    }

    public function computeLeaderboardRank(User $user): int
    {
        if ($user->hasStoredSuperAdminRole()) {
            return 0;
        }

        $id = $user->getId();
        if (null === $id) {
            return 0;
        }

        $score = $user->getScore();

        return 1 + (int) $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->where('u.roles NOT LIKE :superRole')
            ->setParameter('superRole', '%'.User::ROLE_SUPER_ADMIN.'%')
            ->andWhere('u.score > :score OR (u.score = :score AND u.id < :id)')
            ->setParameter('score', $score)
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
