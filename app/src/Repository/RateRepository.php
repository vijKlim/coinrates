<?php

namespace App\Repository;

use App\Entity\Rate;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Rate>
 */
class RateRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Rate::class);
    }

    public function findByPairSince(string $pair, DateTimeImmutable $since): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.ratePair', 'p')
            ->where('p.pair = :pair')
            ->andWhere('r.collectedAt >= :since')
            ->setParameter('pair', $pair)
            ->setParameter('since', $since)
            ->orderBy('r.collectedAt', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    public function findByPairBetween(string $pair, DateTimeImmutable $start, DateTimeImmutable $end): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.ratePair', 'p')
            ->where('p.pair = :pair')
            ->andWhere('r.collectedAt BETWEEN :start AND :end')
            ->setParameter('pair', $pair)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy('r.collectedAt', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }
}
