<?php

namespace App\Repository;

use App\Entity\Statistique;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Statistique>
 */
class StatistiqueRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Statistique::class);
    }

    /**
     * Trouve les statistiques d'un client
     */
    public function findByClient(int $clientId): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.client = :clientId')
            ->setParameter('clientId', $clientId)
            ->orderBy('s.dateCalcul', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les statistiques par type
     */
    public function findByType(string $type): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.typeStat = :type')
            ->setParameter('type', $type)
            ->orderBy('s.dateCalcul', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
