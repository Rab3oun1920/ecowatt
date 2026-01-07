<?php

namespace App\Repository;

use App\Entity\ConsommationEnergie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ConsommationEnergie>
 */
class ConsommationEnergieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ConsommationEnergie::class);
    }

    /**
     * Récupère la consommation par jour pour un utilisateur
     */
    public function getConsommationParJour(int $userId, \DateTimeInterface $startDate, \DateTimeInterface $endDate): array
    {
        return $this->createQueryBuilder('ce')
            ->select('DATE(ce.dateHeure) as jour, SUM(ce.consommation) as total')
            ->innerJoin('ce.appareil', 'a')
            ->innerJoin('a.lieu', 'l')
            ->innerJoin('l.client', 'c')
            ->where('c.id = :userId')
            ->andWhere('ce.dateHeure BETWEEN :start AND :end')
            ->setParameter('userId', $userId)
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->groupBy('jour')
            ->orderBy('jour', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère la consommation par mois pour un client
     */
    public function getConsommationParMois(int $clientId, int $year, int $month): float
    {
        $startDate = new \DateTime("$year-$month-01");
        $endDate = (clone $startDate)->modify('last day of this month');

        $result = $this->createQueryBuilder('ce')
            ->select('SUM(ce.consommation) as total')
            ->innerJoin('ce.appareil', 'a')
            ->innerJoin('a.lieu', 'l')
            ->innerJoin('l.client', 'c')
            ->where('c.id = :clientId')
            ->andWhere('ce.dateHeure BETWEEN :start AND :end')
            ->setParameter('clientId', $clientId)
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ?? 0.0;
    }

    /**
     * Récupère le total de consommation pour une période
     */
    public function getTotalByPeriode(int $clientId, \DateTimeInterface $start, \DateTimeInterface $end): float
    {
        $result = $this->createQueryBuilder('ce')
            ->select('SUM(ce.consommation) as total')
            ->innerJoin('ce.appareil', 'a')
            ->innerJoin('a.lieu', 'l')
            ->innerJoin('l.client', 'c')
            ->where('c.id = :clientId')
            ->andWhere('ce.dateHeure BETWEEN :start AND :end')
            ->setParameter('clientId', $clientId)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ?? 0.0;
    }

    /**
     * Récupère les dernières consommations
     */
    public function getDernieresConsommations(int $limit = 10): array
    {
        return $this->createQueryBuilder('ce')
            ->orderBy('ce.dateHeure', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
