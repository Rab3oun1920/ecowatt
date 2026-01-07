<?php

namespace App\Repository;

use App\Entity\Appareil;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Appareil>
 */
class AppareilRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Appareil::class);
    }

    /**
     * Trouve les appareils d'un client
     */
    public function findByClient(int $clientId): array
    {
        return $this->createQueryBuilder('a')
            ->innerJoin('a.lieu', 'l')
            ->innerJoin('l.client', 'c')
            ->where('c.id = :clientId')
            ->setParameter('clientId', $clientId)
            ->orderBy('a.localisation', 'ASC')
            ->addOrderBy('a.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les appareils d'un lieu
     */
    public function findByLieu(int $lieuId): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.lieu = :lieuId')
            ->setParameter('lieuId', $lieuId)
            ->orderBy('a.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les top consommateurs d'un client
     */
    public function getTopConsommateurs(int $clientId, int $limit = 5): array
    {
        return $this->createQueryBuilder('a')
            ->innerJoin('a.lieu', 'l')
            ->innerJoin('l.client', 'c')
            ->where('c.id = :clientId')
            ->andWhere('a.consommationHoraire IS NOT NULL')
            ->setParameter('clientId', $clientId)
            ->orderBy('a.consommationHoraire', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte les appareils par statut
     */
    public function countByStatut(string $statut): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->where('a.statut = :statut')
            ->setParameter('statut', $statut)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Compte les appareils d'un client par statut
     */
    public function countByClientAndStatut(int $clientId, string $statut): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->innerJoin('a.lieu', 'l')
            ->innerJoin('l.client', 'c')
            ->where('c.id = :clientId')
            ->andWhere('a.statut = :statut')
            ->setParameter('clientId', $clientId)
            ->setParameter('statut', $statut)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Trouve les appareils en veille
     */
    public function findEnVeille(): array
    {
        return $this->findBy(['statut' => 'veille']);
    }
}
