<?php

namespace App\Repository;

use App\Entity\Tournament;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TournamentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tournament::class);
    }

    /**
     * Tournois en cours : start <= now <= end
     */
    public function findOngoing(): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.startDate <= :now')
            ->andWhere('t.endDate >= :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('t.startDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Tournois à venir : start > now
     */
    public function findUpcoming(): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.startDate > :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('t.startDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Tournois terminés : end < now
     */
    public function findFinished(): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.endDate < :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('t.endDate', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
