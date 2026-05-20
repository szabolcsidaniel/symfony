<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Review;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Review>
 */
class ReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Review::class);
    }

    /** @return Review[] */
    public function findAllOrderedByDate(): array
    {
        return $this->findBy([], ['createdAt' => 'DESC']);
    }

    /** @return Review[] */
    public function findByCompanyName(string $query): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.companyName LIKE :query')
            ->setParameter('query', '%'.$query.'%')
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Returns distinct company names matching the given prefix/substring, max 10 results.
     *
     * @return string[]
     */
    public function findDistinctCompanyNames(string $query): array
    {
        $rows = $this->createQueryBuilder('r')
            ->select('DISTINCT r.companyName')
            ->where('r.companyName LIKE :query')
            ->setParameter('query', '%'.$query.'%')
            ->orderBy('r.companyName', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getArrayResult();

        return array_column($rows, 'companyName');
    }

    /**
     * Returns per-company statistics ordered by average rating descending.
     *
     * Each row contains: companyName, reviewCount, avgRating, rating1–rating5.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getCompanyStats(): array
    {
        return $this->createQueryBuilder('r')
            ->select(
                'r.companyName',
                'COUNT(r.id) AS reviewCount',
                'AVG(r.rating) AS avgRating',
                'SUM(CASE WHEN r.rating = 1 THEN 1 ELSE 0 END) AS rating1',
                'SUM(CASE WHEN r.rating = 2 THEN 1 ELSE 0 END) AS rating2',
                'SUM(CASE WHEN r.rating = 3 THEN 1 ELSE 0 END) AS rating3',
                'SUM(CASE WHEN r.rating = 4 THEN 1 ELSE 0 END) AS rating4',
                'SUM(CASE WHEN r.rating = 5 THEN 1 ELSE 0 END) AS rating5',
            )
            ->groupBy('r.companyName')
            ->orderBy('avgRating', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
