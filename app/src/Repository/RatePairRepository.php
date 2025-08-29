<?php

namespace App\Repository;

use App\Entity\RatePair;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RatePair>
 */
class RatePairRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RatePair::class);
    }

    public function findActive(): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.enabled = true')
            ->orderBy('r.pair', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findActiveByProvider(string $providerCode): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.enabled = true')
            ->andWhere('r.provider = :provider')
            ->setParameter('provider', $providerCode)
            ->orderBy('r.pair', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
