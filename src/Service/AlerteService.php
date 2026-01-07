<?php

namespace App\Service;

use App\Entity\Alerte;
use App\Entity\Client;
use App\Entity\Appareil;
use App\Repository\AppareilRepository;
use App\Repository\ConsommationEnergieRepository;
use Doctrine\ORM\EntityManagerInterface;

class AlerteService
{
    private const SEUIL_CONSOMMATION_HORAIRE = 3.0; // kWh
    private const SEUIL_VEILLE_JOURS = 2;

    public function __construct(
        private EntityManagerInterface $em,
        private AppareilRepository $appareilRepo,
        private ConsommationEnergieRepository $consommationRepo
    ) {
    }

    /**
     * Détecte les anomalies de consommation
     */
    public function detecterAnomalies(Client $client): int
    {
        $appareils = $this->appareilRepo->findByClient($client->getId());
        $count = 0;

        foreach ($appareils as $appareil) {
            // Vérifier la consommation excessive
            if ($appareil->getConsommationHoraire() &&
                (float) $appareil->getConsommationHoraire() > self::SEUIL_CONSOMMATION_HORAIRE) {

                $message = sprintf(
                    "L'appareil %s consomme %s kWh/h, ce qui est anormalement élevé.",
                    $appareil->getNom(),
                    $appareil->getConsommationHoraire()
                );

                $this->creerAlerte($client, 'anomalie', $message, 'danger', $appareil);
                $count++;
            }

            // Vérifier les appareils en veille prolongée
            if ($appareil->getStatut() === 'veille') {
                $message = sprintf(
                    "L'appareil %s est en veille. Éteignez-le complètement pour économiser de l'énergie.",
                    $appareil->getNom()
                );

                $this->creerAlerte($client, 'appareil_veille', $message, 'warning', $appareil);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Crée une alerte
     */
    public function creerAlerte(
        Client $client,
        string $type,
        string $message,
        string $niveau = 'info',
        ?Appareil $appareil = null
    ): Alerte {
        $alerte = new Alerte();
        $alerte->setClient($client);
        $alerte->setType($type);
        $alerte->setMessage($message);
        $alerte->setNiveau($niveau);
        $alerte->setEstLue(false);

        if ($appareil) {
            $alerte->setAppareil($appareil);
        }

        $this->em->persist($alerte);
        $this->em->flush();

        return $alerte;
    }

    /**
     * Vérifie les seuils de consommation
     */
    public function verifierSeuils(Client $client): int
    {
        $consommationMensuelle = $this->consommationRepo->getConsommationParMois(
            $client->getId(),
            (int) date('Y'),
            (int) date('m')
        );

        $seuilMensuel = 500; // kWh
        $count = 0;

        if ($consommationMensuelle > $seuilMensuel) {
            $message = sprintf(
                "Votre consommation mensuelle (%s kWh) dépasse le seuil recommandé de %s kWh.",
                round($consommationMensuelle, 2),
                $seuilMensuel
            );

            $this->creerAlerte($client, 'seuil_depasse', $message, 'warning');
            $count++;
        }

        return $count;
    }

    /**
     * Marque une alerte comme lue
     */
    public function marquerLue(Alerte $alerte): void
    {
        $alerte->setEstLue(true);
        $this->em->flush();
    }

    /**
     * Envoie les alertes non envoyées
     */
    public function envoyerAlertes(): int
    {
        $qb = $this->em->createQueryBuilder();
        $alertes = $qb->select('a')
            ->from(Alerte::class, 'a')
            ->where('a.dateEnvoi IS NULL')
            ->getQuery()
            ->getResult();

        $count = 0;
        foreach ($alertes as $alerte) {
            // Dans une vraie application, on enverrait un email ou une notification
            $alerte->setDateEnvoi(new \DateTime());
            $count++;
        }

        $this->em->flush();

        return $count;
    }
}
