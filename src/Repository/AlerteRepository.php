<?php

namespace App\Repository;

use App\Entity\Alerte;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Alerte>
 */
class AlerteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Alerte::class);
    }

    /**
     * Trouve les alertes non lues d'un client
     */
    public function findNonLues(int $clientId): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.client = :clientId')
            ->andWhere('a.estLue = :lue')
            ->setParameter('clientId', $clientId)
            ->setParameter('lue', false)
            ->orderBy('a.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte les alertes non lues d'un client
     */
    public function countNonLues(int $clientId): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->where('a.client = :clientId')
            ->andWhere('a.estLue = :lue')
            ->setParameter('clientId', $clientId)
            ->setParameter('lue', false)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Trouve les alertes par niveau
     */
    public function findByNiveau(string $niveau): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.niveau = :niveau')
            ->setParameter('niveau', $niveau)
            ->orderBy('a.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les alertes récentes d'un client
     */
    public function findRecentes(int $clientId, int $limit = 5): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.client = :clientId')
            ->setParameter('clientId', $clientId)
            ->orderBy('a.dateCreation', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
