<?php

namespace App\Repository;

use App\Entity\Facture;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Facture>
 */
class FactureRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Facture::class);
    }

    /**
     * Trouve les factures d'un client
     */
    public function findByClient(int $clientId): array
    {
        return $this->createQueryBuilder('f')
            ->where('f.client = :clientId')
            ->setParameter('clientId', $clientId)
            ->orderBy('f.periode', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les factures non payées d'un client
     */
    public function findNonPayees(int $clientId): array
    {
        return $this->createQueryBuilder('f')
            ->where('f.client = :clientId')
            ->andWhere('f.statut IN (:statuts)')
            ->setParameter('clientId', $clientId)
            ->setParameter('statuts', ['en_attente', 'en_retard'])
            ->orderBy('f.dateEcheance', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve toutes les factures en retard
     */
    public function findEnRetard(): array
    {
        return $this->createQueryBuilder('f')
            ->where('f.statut = :statut')
            ->setParameter('statut', 'en_retard')
            ->orderBy('f.dateEcheance', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les statistiques annuelles
     */
    public function getStatistiquesAnnuelles(int $year): array
    {
        return $this->createQueryBuilder('f')
            ->select('SUBSTRING(f.periode, 6, 2) as mois, SUM(f.montantTotal) as total, AVG(f.montantTotal) as moyenne')
            ->where('SUBSTRING(f.periode, 1, 4) = :year')
            ->setParameter('year', $year)
            ->groupBy('mois')
            ->orderBy('mois', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte les factures par statut
     */
    public function countByStatut(string $statut): int
    {
        return $this->createQueryBuilder('f')
            ->select('COUNT(f.id)')
            ->where('f.statut = :statut')
            ->setParameter('statut', $statut)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Récupère la dernière facture d'un client
     */
    public function getDerniereFacture(int $clientId): ?Facture
    {
        return $this->createQueryBuilder('f')
            ->where('f.client = :clientId')
            ->setParameter('clientId', $clientId)
            ->orderBy('f.periode', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
