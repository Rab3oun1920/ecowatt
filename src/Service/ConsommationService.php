<?php

namespace App\Service;

use App\Repository\ConsommationEnergieRepository;
use App\Repository\AppareilRepository;

class ConsommationService
{
    public function __construct(
        private ConsommationEnergieRepository $consommationRepo,
        private AppareilRepository $appareilRepo
    ) {
    }

    /**
     * Récupère la consommation par jour
     */
    public function getConsommationParJour(int $userId, int $nbJours = 7): array
    {
        $endDate = new \DateTime();
        $startDate = (clone $endDate)->modify("-{$nbJours} days");

        $consommations = $this->consommationRepo->getConsommationParJour($userId, $startDate, $endDate);

        // Formater les données pour Chart.js
        $labels = [];
        $data = [];

        foreach ($consommations as $conso) {
            $labels[] = (new \DateTime($conso['jour']))->format('d/m');
            $data[] = (float) $conso['total'];
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Récupère la consommation par mois
     */
    public function getConsommationParMois(int $clientId, ?int $year = null, ?int $month = null): float
    {
        if (!$year) {
            $year = (int) date('Y');
        }
        if (!$month) {
            $month = (int) date('m');
        }

        return $this->consommationRepo->getConsommationParMois($clientId, $year, $month);
    }

    /**
     * Calcule les économies réalisées
     */
    public function calculerEconomies(int $clientId): array
    {
        $moisActuel = new \DateTime('first day of this month');
        $moisPrecedent = (clone $moisActuel)->modify('-1 month');

        $consoActuelle = $this->consommationRepo->getTotalByPeriode(
            $clientId,
            $moisActuel,
            new \DateTime()
        );

        $consoPrecedente = $this->consommationRepo->getTotalByPeriode(
            $clientId,
            $moisPrecedent,
            (clone $moisPrecedent)->modify('last day of this month')
        );

        $economie = $consoPrecedente - $consoActuelle;
        $pourcentage = $consoPrecedente > 0 ? ($economie / $consoPrecedente) * 100 : 0;

        return [
            'economie' => round($economie, 2),
            'pourcentage' => round($pourcentage, 2),
            'consoActuelle' => round($consoActuelle, 2),
            'consoPrecedente' => round($consoPrecedente, 2),
        ];
    }

    /**
     * Récupère les tendances de consommation
     */
    public function getTendances(int $clientId): array
    {
        $now = new \DateTime();
        $tendances = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = (clone $now)->modify("-{$i} months");
            $year = (int) $date->format('Y');
            $month = (int) $date->format('m');

            $tendances[] = [
                'periode' => $date->format('M Y'),
                'valeur' => $this->consommationRepo->getConsommationParMois($clientId, $year, $month),
            ];
        }

        return $tendances;
    }

    /**
     * Calcule la consommation totale d'un client
     */
    public function getConsommationTotale(int $clientId): float
    {
        $startOfMonth = new \DateTime('first day of this month');
        $now = new \DateTime();

        return $this->consommationRepo->getTotalByPeriode($clientId, $startOfMonth, $now);
    }
}
