<?php

namespace App\Repository;

use App\Entity\Recommandation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Recommandation>
 */
class RecommandationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Recommandation::class);
    }

    /**
     * Trouve les recommandations non appliquées d'un client
     */
    public function findNonAppliquees(int $clientId): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.client = :clientId')
            ->andWhere('r.estAppliquee = :appliquee')
            ->setParameter('clientId', $clientId)
            ->setParameter('appliquee', false)
            ->orderBy('r.priorite', 'DESC')
            ->addOrderBy('r.dateGeneration', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les recommandations par priorité
     */
    public function findByPriorite(string $priorite): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.priorite = :priorite')
            ->setParameter('priorite', $priorite)
            ->orderBy('r.dateGeneration', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
