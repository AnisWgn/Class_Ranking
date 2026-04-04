<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Article;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Article>
 */
class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

    /**
     * @return list<Article>
     */
    public function searchByQuery(string $query, int $limit = 12): array
    {
        $limit = max(1, min(30, $limit));
        $needle = mb_strtolower(trim($query));
        if ('' === $needle) {
            return [];
        }

        $pat = '%'.addcslashes($needle, '%_\\').'%';

        return $this->createQueryBuilder('a')
            ->where('LOWER(a.title) LIKE :p OR LOWER(a.description) LIKE :p')
            ->setParameter('p', $pat)
            ->orderBy('a.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Tous les articles, du plus récent au plus ancien (médias chargés en une requête).
     *
     * @return list<Article>
     */
    public function findAllOrderedByDateDesc(): array
    {
        return $this->createQueryBuilder('a')
            ->leftJoin('a.media', 'm')->addSelect('m')
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Articles les plus récents, en excluant certains ids (médias chargés).
     *
     * @param list<int> $excludeIds
     *
     * @return list<Article>
     */
    public function findLatestExcludingIds(array $excludeIds, int $limit): array
    {
        $limit = max(1, $limit);
        $excludeIds = array_values(array_unique(array_filter(
            array_map(static fn (mixed $id): int => (int) $id, $excludeIds),
            static fn (int $id): bool => $id > 0
        )));

        $qb = $this->createQueryBuilder('a')
            ->leftJoin('a.media', 'm')->addSelect('m')
            ->orderBy('a.createdAt', 'DESC')
            ->setMaxResults($limit);

        if ($excludeIds !== []) {
            $qb->andWhere('a.id NOT IN (:ids)')->setParameter('ids', $excludeIds);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Dernier article marqué breaking (un seul affiché à la une).
     */
    public function findCurrentBreaking(): ?Article
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.type = :t')
            ->setParameter('t', Article::TYPE_BREAKING)
            ->orderBy('a.createdAt', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

//    /**
//     * @return Article[] Returns an array of Article objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Article
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
