<?php

namespace App\Command;

use App\Entity\Api\User;
use App\Entity\Api\Device;
use App\Entity\Api\Consumption;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:generate-test-consumption',
    description: 'Génère des données de consommation de test pour tous les appareils',
)]
class GenerateTestConsumptionCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Génération de données de consommation de test');

        // Récupérer tous les utilisateurs
        $users = $this->em->getRepository(User::class)->findAll();

        if (empty($users)) {
            $io->error('Aucun utilisateur trouvé dans la base de données!');
            return Command::FAILURE;
        }

        $io->info('Utilisateurs trouvés: ' . count($users));

        $totalConsumptions = 0;

        // Pour chaque utilisateur
        foreach ($users as $user) {
            $io->section('Utilisateur: ' . $user->getEmail());

            $devices = $user->getDevices();

            if ($devices->isEmpty()) {
                $io->warning('  Aucun appareil trouvé pour cet utilisateur');
                continue;
            }

            $io->text('  Appareils trouvés: ' . count($devices));

            // Pour chaque appareil, générer des données de consommation pour ce mois
            foreach ($devices as $device) {
                $io->text('  📱 Appareil: ' . $device->getName());

                // Générer des données pour les 30 derniers jours
                $today = new \DateTimeImmutable();
                for ($i = 0; $i < 30; $i++) {
                    $date = $today->modify("-$i days");

                    // Générer 3-5 enregistrements par jour
                    $recordsPerDay = rand(3, 5);

                    for ($j = 0; $j < $recordsPerDay; $j++) {
                        // Heure aléatoire dans la journée
                        $hour = rand(0, 23);
                        $minute = rand(0, 59);
                        $timestamp = $date->setTime($hour, $minute);

                        // Consommation basée sur la puissance de l'appareil
                        // Si l'appareil est allumé, il consomme entre 50% et 100% de sa puissance
                        // Si éteint, entre 0% et 10% (veille)
                        $powerRating = $device->getPowerRating() ?: 100; // Défaut 100W si null

                        if ($device->getStatus() === 'ON' || rand(0, 1) === 1) {
                            // Appareil en utilisation (50% à 100% de la puissance)
                            $consumptionValue = ($powerRating / 1000) * (rand(50, 100) / 100);
                        } else {
                            // Appareil en veille (0% à 10% de la puissance)
                            $consumptionValue = ($powerRating / 1000) * (rand(0, 10) / 100);
                        }

                        // Calculer le coût (prix par kWh = 0.15 EUR)
                        $cost = $consumptionValue * 0.15;

                        $consumption = new Consumption();
                        $consumption->setDevice($device);
                        $consumption->setTimestamp($timestamp);
                        $consumption->setConsumptionValue(round($consumptionValue, 3));
                        $consumption->setCost(round($cost, 3));

                        $this->em->persist($consumption);
                        $totalConsumptions++;
                    }
                }

                $io->text("    ✓ " . (30 * $recordsPerDay) . " enregistrements créés");
            }
        }

        $this->em->flush();

        $io->success("$totalConsumptions enregistrements de consommation générés avec succès!");

        $io->table(
            ['Statistique', 'Valeur'],
            [
                ['Utilisateurs', count($users)],
                ['Période', '30 derniers jours'],
                ['Total enregistrements', $totalConsumptions],
            ]
        );

        $io->note([
            'Les données de consommation sont maintenant disponibles.',
            'Vous pouvez voir vos statistiques sur http://localhost:8000/user-dashboard.html',
            '',
            'Les endpoints suivants retourneront maintenant des données réelles:',
            '- /api/consumption/current',
            '- /api/consumption/today',
            '- /api/consumption/week',
            '- /api/consumption/month',
            '- /api/consumption/stats',
        ]);

        return Command::SUCCESS;
    }
}
