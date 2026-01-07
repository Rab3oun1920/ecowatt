<?php

namespace App\Service;

use App\Entity\Client;
use App\Entity\Statistique;
use App\Repository\ConsommationEnergieRepository;
use Doctrine\ORM\EntityManagerInterface;

class StatistiqueService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ConsommationEnergieRepository $consommationRepo
    ) {
    }

    /**
     * Calcule les statistiques pour un client
     */
    public function calculerStatistiques(Client $client): array
    {
        $stats = [];

        // Statistique journalière
        $today = new \DateTime();
        $startOfDay = (clone $today)->setTime(0, 0, 0);

        $consoJour = $this->consommationRepo->getTotalByPeriode($client->getId(), $startOfDay, $today);

        $statJour = new Statistique();
        $statJour->setClient($client);
        $statJour->setTypeStat('consommation_journaliere');
        $statJour->setPeriodeDebut($startOfDay);
        $statJour->setPeriodeFin($today);
        $statJour->setValeur((string) $consoJour);
        $statJour->setUnite('kWh');

        $this->em->persist($statJour);
        $stats[] = $statJour;

        // Statistique mensuelle
        $startOfMonth = new \DateTime('first day of this month');
        $consoMois = $this->consommationRepo->getTotalByPeriode($client->getId(), $startOfMonth, $today);

        $statMois = new Statistique();
        $statMois->setClient($client);
        $statMois->setTypeStat('consommation_mensuelle');
        $statMois->setPeriodeDebut($startOfMonth);
        $statMois->setPeriodeFin($today);
        $statMois->setValeur((string) $consoMois);
        $statMois->setUnite('kWh');

        $this->em->persist($statMois);
        $stats[] = $statMois;

        // Statistique annuelle
        $startOfYear = new \DateTime('first day of January this year');
        $consoAnnee = $this->consommationRepo->getTotalByPeriode($client->getId(), $startOfYear, $today);

        $statAnnee = new Statistique();
        $statAnnee->setClient($client);
        $statAnnee->setTypeStat('consommation_annuelle');
        $statAnnee->setPeriodeDebut($startOfYear);
        $statAnnee->setPeriodeFin($today);
        $statAnnee->setValeur((string) $consoAnnee);
        $statAnnee->setUnite('kWh');

        $this->em->persist($statAnnee);
        $stats[] = $statAnnee;

        $this->em->flush();

        return $stats;
    }

    /**
     * Compare deux périodes
     */
    public function comparer(\DateTimeInterface $periode1Debut, \DateTimeInterface $periode1Fin, \DateTimeInterface $periode2Debut, \DateTimeInterface $periode2Fin, Client $client): array
    {
        $consoPeriode1 = $this->consommationRepo->getTotalByPeriode($client->getId(), $periode1Debut, $periode1Fin);
        $consoPeriode2 = $this->consommationRepo->getTotalByPeriode($client->getId(), $periode2Debut, $periode2Fin);

        $ecart = $consoPeriode1 - $consoPeriode2;
        $pourcentage = $consoPeriode2 > 0 ? ($ecart / $consoPeriode2) * 100 : 0;

        return [
            'periode1' => round($consoPeriode1, 2),
            'periode2' => round($consoPeriode2, 2),
            'ecart' => round($ecart, 2),
            'pourcentage' => round($pourcentage, 2),
        ];
    }

    /**
     * Calcule la moyenne de consommation
     */
    public function getMoyenneConsommation(Client $client, int $nbMois = 3): float
    {
        $total = 0;
        $now = new \DateTime();

        for ($i = 0; $i < $nbMois; $i++) {
            $date = (clone $now)->modify("-{$i} months");
            $year = (int) $date->format('Y');
            $month = (int) $date->format('m');

            $total += $this->consommationRepo->getConsommationParMois($client->getId(), $year, $month);
        }

        return $nbMois > 0 ? $total / $nbMois : 0;
    }
}
