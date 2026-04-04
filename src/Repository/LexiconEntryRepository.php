<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\LexiconEntry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LexiconEntry>
 */
class LexiconEntryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LexiconEntry::class);
    }

    /**
     * Recherche insensible à la casse sur le titre et la définition (LIKE).
     *
     * @return array{items: list<LexiconEntry>, total: int, lastPage: int, page: int}
     */
    public function findPaginated(int $page, int $perPage, ?string $searchQuery): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $qLower = mb_strtolower(trim((string) $searchQuery));

        $countQb = $this->createQueryBuilder('l')->select('COUNT(l.id)');
        if ('' !== $qLower) {
            $countQb->where('LOWER(l.title) LIKE :needle OR LOWER(l.definition) LIKE :needle')
                ->setParameter('needle', '%'.$qLower.'%');
        }
        $total = (int) $countQb->getQuery()->getSingleScalarResult();

        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min($page, $lastPage);

        $qb = $this->createQueryBuilder('l')
            ->orderBy('l.sortOrder', 'ASC')
            ->addOrderBy('l.id', 'ASC')
            ->setFirstResult(($page - 1) * $perPage)
            ->setMaxResults($perPage);

        if ('' !== $qLower) {
            $qb->andWhere('LOWER(l.title) LIKE :needle OR LOWER(l.definition) LIKE :needle')
                ->setParameter('needle', '%'.$qLower.'%');
        }

        /** @var list<LexiconEntry> $items */
        $items = $qb->getQuery()->getResult();

        return [
            'items' => $items,
            'total' => $total,
            'lastPage' => $lastPage,
            'page' => $page,
        ];
    }

    /**
     * @return list<LexiconEntry>
     */
    public function searchLimited(string $query, int $limit = 12): array
    {
        $limit = max(1, min(30, $limit));
        $qLower = mb_strtolower(trim($query));
        if ('' === $qLower) {
            return [];
        }

        $needle = '%'.addcslashes($qLower, '%_\\').'%';

        return $this->createQueryBuilder('l')
            ->where('LOWER(l.title) LIKE :needle OR LOWER(l.definition) LIKE :needle')
            ->setParameter('needle', $needle)
            ->orderBy('l.sortOrder', 'ASC')
            ->addOrderBy('l.id', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
