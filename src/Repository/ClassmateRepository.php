<?php

namespace App\Repository;

use App\Entity\Classmate;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Classmate>
 */
class ClassmateRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Classmate::class);
    }

    /**
     * Classement : score décroissant, puis id pour départager les ex-aequo.
     *
     * @return list<Classmate>
     */
    public function findTopByScore(int $limit): array
    {
        return $this->createQueryBuilder('c')
            ->orderBy('c.score', 'DESC')
            ->addOrderBy('c.id', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Rang affiché (même règle d’ordre que le leaderboard : score puis id).
     */
    public function computeLeaderboardRank(Classmate $classmate): int
    {
        $score = $classmate->getScore() ?? 0;
        $id = $classmate->getId();
        if (null === $id) {
            return 0;
        }

        return 1 + (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->where('c.score > :score OR (c.score = :score AND c.id < :id)')
            ->setParameter('score', $score)
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();
    }

    //    /**
    //     * @return Classmate[] Returns an array of Classmate objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Classmate
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
