<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Twig\Environment;

class NotificationService
{
    public function __construct(
        private MailerInterface $mailer,
        private Environment $twig
    ) {
    }

    /**
     * Envoie un email
     */
    public function envoyerEmail(string $destinataire, string $sujet, string $template, array $context = []): void
    {
        // Rendre le template
        $htmlContent = $this->twig->render($template, $context);

        // Créer l'email
        $email = (new Email())
            ->from('noreply@ecowatt.com')
            ->to($destinataire)
            ->subject($sujet)
            ->html($htmlContent);

        // Envoyer
        try {
            $this->mailer->send($email);
        } catch (\Exception $e) {
            // Logger l'erreur
            // Dans une vraie application, on utiliserait le logger Symfony
        }
    }

    /**
     * Envoie une notification d'alerte
     */
    public function envoyerNotificationAlerte(string $destinataire, string $message, string $niveau): void
    {
        $sujet = match($niveau) {
            'danger' => 'URGENT : Alerte critique EcoWatt',
            'warning' => 'Attention : Alerte EcoWatt',
            default => 'Information EcoWatt',
        };

        $this->envoyerEmail(
            $destinataire,
            $sujet,
            'emails/alerte.html.twig',
            [
                'message' => $message,
                'niveau' => $niveau,
            ]
        );
    }

    /**
     * Envoie une notification de facture
     */
    public function envoyerNotificationFacture(string $destinataire, float $montant, string $periode): void
    {
        $this->envoyerEmail(
            $destinataire,
            'Votre facture EcoWatt pour ' . $periode,
            'emails/facture.html.twig',
            [
                'montant' => $montant,
                'periode' => $periode,
            ]
        );
    }

    /**
     * Envoie une notification de recommandation
     */
    public function envoyerNotificationRecommandation(string $destinataire, string $recommandation, float $economieEstimee): void
    {
        $this->envoyerEmail(
            $destinataire,
            'Nouvelle recommandation d\'économie d\'énergie',
            'emails/recommandation.html.twig',
            [
                'recommandation' => $recommandation,
                'economieEstimee' => $economieEstimee,
            ]
        );
    }
}
