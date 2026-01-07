<?php

namespace App\Service;

use App\Entity\Facture;
use App\Entity\SystemePaiement;
use Doctrine\ORM\EntityManagerInterface;

class PaiementService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {
    }

    /**
     * Traite un paiement
     */
    public function traiterPaiement(Facture $facture, string $moyenPaiement): SystemePaiement
    {
        // Générer une référence unique
        $reference = $this->genererReference();

        // Créer l'enregistrement de paiement
        $paiement = new SystemePaiement();
        $paiement->setFacture($facture);
        $paiement->setMoyenPaiement($moyenPaiement);
        $paiement->setMontant($facture->getMontantTotal());
        $paiement->setReferenceTransaction($reference);

        // Simuler le traitement du paiement
        $success = $this->simulerPaiement($moyenPaiement);

        if ($success) {
            $paiement->setStatutPaiement('valide');
            $facture->setStatut('payee');
            $facture->setDatePaiement(new \DateTime());
        } else {
            $paiement->setStatutPaiement('refuse');
        }

        $this->em->persist($paiement);
        $this->em->flush();

        return $paiement;
    }

    /**
     * Génère une référence de transaction unique
     */
    private function genererReference(): string
    {
        return 'PAY-' . date('Y-m-d') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));
    }

    /**
     * Simule le traitement d'un paiement (à remplacer par une vraie API de paiement)
     */
    private function simulerPaiement(string $moyenPaiement): bool
    {
        // Dans une vraie application, on appellerait une API de paiement (Stripe, PayPal, etc.)
        // Ici on simule : 95% de succès
        return rand(1, 100) <= 95;
    }

    /**
     * Annule un paiement
     */
    public function annulerPaiement(SystemePaiement $paiement): void
    {
        $paiement->setStatutPaiement('annule');

        $facture = $paiement->getFacture();
        if ($facture) {
            $facture->setStatut('en_attente');
            $facture->setDatePaiement(null);
        }

        $this->em->flush();
    }

    /**
     * Vérifie le statut d'un paiement
     */
    public function verifierStatut(SystemePaiement $paiement): string
    {
        return $paiement->getStatutPaiement();
    }
}
