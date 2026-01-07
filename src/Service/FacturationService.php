<?php

namespace App\Service;

use App\Entity\Client;
use App\Entity\Facture;
use App\Repository\ConsommationEnergieRepository;
use Doctrine\ORM\EntityManagerInterface;

class FacturationService
{
    private const PRIX_KWH = 1.5; // Prix du kWh en DH
    private const TAUX_TVA = 0.20; // 20%

    public function __construct(
        private EntityManagerInterface $em,
        private ConsommationEnergieRepository $consommationRepo
    ) {
    }

    /**
     * Génère une facture mensuelle pour un client
     */
    public function genererFactureMensuelle(Client $client, ?string $periode = null): Facture
    {
        if (!$periode) {
            $periode = date('Y-m');
        }

        [$year, $month] = explode('-', $periode);

        // Calculer la consommation totale du mois
        $consommationTotale = $this->consommationRepo->getConsommationParMois(
            $client->getId(),
            (int) $year,
            (int) $month
        );

        // Calculer les montants
        $montantHT = $consommationTotale * self::PRIX_KWH;
        $montantTVA = $montantHT * self::TAUX_TVA;
        $montantTotal = $montantHT + $montantTVA;

        // Créer la facture
        $facture = new Facture();
        $facture->setClient($client);
        $facture->setPeriode($periode);
        $facture->setMontantHT($montantHT);
        $facture->setMontantTVA($montantTVA);
        $facture->setMontantTotal($montantTotal);
        $facture->setConsommationTotale($consommationTotale);
        $facture->setStatut('en_attente');

        // Date d'échéance : 15 jours après l'envoi
        $dateEcheance = (new \DateTime())->modify('+15 days');
        $facture->setDateEcheance($dateEcheance);

        $this->em->persist($facture);
        $this->em->flush();

        return $facture;
    }

    /**
     * Calcule les montants d'une facture
     */
    public function calculerMontants(float $consommation): array
    {
        $montantHT = $consommation * self::PRIX_KWH;
        $montantTVA = $montantHT * self::TAUX_TVA;
        $montantTotal = $montantHT + $montantTVA;

        return [
            'montantHT' => round($montantHT, 2),
            'montantTVA' => round($montantTVA, 2),
            'montantTotal' => round($montantTotal, 2),
        ];
    }

    /**
     * Génère un PDF pour une facture (simplifié)
     */
    public function genererPDF(Facture $facture): string
    {
        // Dans une vraie application, on utiliserait une bibliothèque comme TCPDF ou Dompdf
        // Ici on retourne juste le nom du fichier
        $filename = 'facture_' . $facture->getPeriode() . '_' . $facture->getId() . '.pdf';

        $facture->setFichierPDF($filename);
        $this->em->flush();

        return $filename;
    }

    /**
     * Marque une facture comme payée
     */
    public function marquerPayee(Facture $facture): void
    {
        $facture->setStatut('payee');
        $facture->setDatePaiement(new \DateTime());

        $this->em->flush();
    }

    /**
     * Vérifie et marque les factures en retard
     */
    public function verifierFacturesEnRetard(): int
    {
        $qb = $this->em->createQueryBuilder();
        $factures = $qb->select('f')
            ->from(Facture::class, 'f')
            ->where('f.statut = :statut')
            ->andWhere('f.dateEcheance < :now')
            ->setParameter('statut', 'en_attente')
            ->setParameter('now', new \DateTime())
            ->getQuery()
            ->getResult();

        $count = 0;
        foreach ($factures as $facture) {
            $facture->setStatut('en_retard');
            $count++;
        }

        $this->em->flush();

        return $count;
    }
}
