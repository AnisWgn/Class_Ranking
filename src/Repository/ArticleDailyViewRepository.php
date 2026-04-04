<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Article;
use App\Entity\ArticleDailyView;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ArticleDailyView>
 */
class ArticleDailyViewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ArticleDailyView::class);
    }

    public function findOneByArticleAndDate(Article $article, \DateTimeImmutable $day): ?ArticleDailyView
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.article = :a')
            ->andWhere('v.statDate = :d')
            ->setParameter('a', $article)
            ->setParameter('d', $day->format('Y-m-d'))
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Articles les plus vus pour un jour donné (tri décroissant).
     *
     * @return list<Article>
     */
    public function findTopArticlesForDay(\DateTimeImmutable $day, int $limit = 20): array
    {
        if ($limit < 1) {
            return [];
        }

        $rows = $this->createQueryBuilder('v')
            ->addSelect('a')
            ->innerJoin('v.article', 'a')
            ->andWhere('v.statDate = :d')
            ->setParameter('d', $day->format('Y-m-d'))
            ->orderBy('v.viewCount', 'DESC')
            ->addOrderBy('a.id', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $out = [];
        foreach ($rows as $row) {
            if ($row instanceof ArticleDailyView) {
                $article = $row->getArticle();
                if ($article instanceof Article) {
                    $out[] = $article;
                }
            }
        }

        return $out;
    }
}
