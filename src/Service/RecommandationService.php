<?php

namespace App\Service;

use App\Entity\Client;
use App\Entity\Recommandation;
use App\Repository\AppareilRepository;
use App\Repository\ConsommationEnergieRepository;
use Doctrine\ORM\EntityManagerInterface;

class RecommandationService
{
    public function __construct(
        private EntityManagerInterface $em,
        private AppareilRepository $appareilRepo,
        private ConsommationEnergieRepository $consommationRepo
    ) {
    }

    /**
     * Génère des recommandations personnalisées
     */
    public function genererRecommandations(Client $client): int
    {
        $count = 0;

        // Recommandation 1 : Appareils en veille
        $appareilsVeille = $this->appareilRepo->findBy([
            'statut' => 'veille'
        ]);

        $appareilsVeilleClient = array_filter($appareilsVeille, function($appareil) use ($client) {
            return $appareil->getLieu()->getClient()->getId() === $client->getId();
        });

        if (count($appareilsVeilleClient) > 0) {
            $economieEstimee = count($appareilsVeilleClient) * 5 * 30; // 5 DH/mois par appareil

            $this->creerRecommandation(
                $client,
                "Vous avez " . count($appareilsVeilleClient) . " appareil(s) en veille. En les éteignant complètement, vous pourriez économiser jusqu'à " . $economieEstimee . " DH par mois.",
                'economie',
                'haute',
                $economieEstimee,
                10.0
            );
            $count++;
        }

        // Recommandation 2 : Appareils programmables
        $appareilsProgrammables = $this->appareilRepo->findBy([
            'estProgrammable' => true
        ]);

        $appareilsProgrammablesClient = array_filter($appareilsProgrammables, function($appareil) use ($client) {
            return $appareil->getLieu()->getClient()->getId() === $client->getId() &&
                   $appareil->getProgrammations()->isEmpty();
        });

        if (count($appareilsProgrammablesClient) > 0) {
            $this->creerRecommandation(
                $client,
                "Programmez vos appareils (chauffage, climatisation) pour qu'ils fonctionnent uniquement quand nécessaire. Économies potentielles : 15-20%.",
                'economie',
                'moyenne',
                100.0,
                15.0
            );
            $count++;
        }

        // Recommandation 3 : Heures creuses
        $this->creerRecommandation(
            $client,
            "Utilisez vos appareils énergivores (lave-linge, lave-vaisselle) pendant les heures creuses pour réduire votre facture.",
            'economie',
            'moyenne',
            50.0,
            8.0
        );
        $count++;

        $this->em->flush();

        return $count;
    }

    /**
     * Crée une recommandation
     */
    private function creerRecommandation(
        Client $client,
        string $contenu,
        string $categorisation,
        string $priorite,
        ?float $economieEstimee = null,
        ?float $pourcentageEconomie = null
    ): Recommandation {
        $recommandation = new Recommandation();
        $recommandation->setClient($client);
        $recommandation->setContenu($contenu);
        $recommandation->setCategorisation($categorisation);
        $recommandation->setPriorite($priorite);
        $recommandation->setEconomieEstimee($economieEstimee ? (string) $economieEstimee : null);
        $recommandation->setPourcentageEconomie($pourcentageEconomie ? (string) $pourcentageEconomie : null);
        $recommandation->setEstAppliquee(false);

        $this->em->persist($recommandation);

        return $recommandation;
    }

    /**
     * Analyse le comportement de consommation
     */
    public function analyserComportement(Client $client): array
    {
        $consommationActuelle = $this->consommationRepo->getConsommationParMois(
            $client->getId(),
            (int) date('Y'),
            (int) date('m')
        );

        $moyenneNationale = 350; // kWh

        $comparaison = $consommationActuelle - $moyenneNationale;
        $pourcentage = ($comparaison / $moyenneNationale) * 100;

        return [
            'consommationActuelle' => round($consommationActuelle, 2),
            'moyenneNationale' => $moyenneNationale,
            'ecart' => round($comparaison, 2),
            'pourcentage' => round($pourcentage, 2),
        ];
    }

    /**
     * Calcule les économies potentielles
     */
    public function calculerEconomiesPotentielles(Client $client): float
    {
        $appareils = $this->appareilRepo->findByClient($client->getId());

        $economiesPotentielles = 0;

        foreach ($appareils as $appareil) {
            // Si en veille : économie possible
            if ($appareil->getStatut() === 'veille') {
                $economiesPotentielles += 5; // 5 DH/mois par appareil
            }

            // Si programmable mais non programmé : économie possible
            if ($appareil->isEstProgrammable() && $appareil->getProgrammations()->isEmpty()) {
                $economiesPotentielles += 15; // 15 DH/mois par appareil
            }
        }

        return $economiesPotentielles;
    }
}
