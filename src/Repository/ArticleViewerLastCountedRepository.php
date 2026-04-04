<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Article;
use App\Entity\ArticleViewerLastCounted;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ArticleViewerLastCounted>
 */
class ArticleViewerLastCountedRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ArticleViewerLastCounted::class);
    }

    public function findOneByArticleAndViewerKey(Article $article, string $viewerKey): ?ArticleViewerLastCounted
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.article = :a')
            ->andWhere('c.viewerKey = :k')
            ->setParameter('a', $article)
            ->setParameter('k', $viewerKey)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
