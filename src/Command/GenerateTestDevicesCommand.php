<?php

namespace App\Command;

use App\Entity\Api\User;
use App\Entity\Api\Device;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:generate-test-devices',
    description: 'Génère des appareils de test pour tous les utilisateurs',
)]
class GenerateTestDevicesCommand extends Command
{
    private array $deviceTemplates = [
        ['name' => 'Réfrigérateur', 'type' => 'REFRIGERATOR', 'power' => 150, 'location' => 'Cuisine'],
        ['name' => 'TV Salon', 'type' => 'TV', 'power' => 100, 'location' => 'Salon'],
        ['name' => 'Climatisation', 'type' => 'AC', 'power' => 2000, 'location' => 'Salon'],
        ['name' => 'Lave-linge', 'type' => 'WASHER', 'power' => 2200, 'location' => 'Salle de bain'],
        ['name' => 'Lampe Bureau', 'type' => 'LIGHT', 'power' => 60, 'location' => 'Bureau'],
        ['name' => 'Ordinateur', 'type' => 'OTHER', 'power' => 300, 'location' => 'Bureau'],
        ['name' => 'Chauffage', 'type' => 'HEATER', 'power' => 1500, 'location' => 'Chambre'],
    ];

    public function __construct(
        private EntityManagerInterface $em
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Génération d\'appareils de test');

        // Récupérer tous les utilisateurs
        $users = $this->em->getRepository(User::class)->findAll();

        if (empty($users)) {
            $io->error('Aucun utilisateur trouvé dans la base de données!');
            return Command::FAILURE;
        }

        $io->info('Utilisateurs trouvés: ' . count($users));

        $totalDevices = 0;

        foreach ($users as $user) {
            $io->section('Utilisateur: ' . $user->getEmail());

            // Vérifier si l'utilisateur a déjà des appareils
            $existingDevices = $user->getDevices();
            if (!$existingDevices->isEmpty()) {
                $io->text('  Déjà ' . count($existingDevices) . ' appareil(s) - ignoré');
                continue;
            }

            // Générer 3-5 appareils aléatoires pour cet utilisateur
            $devicesToCreate = rand(3, 5);
            $selectedTemplates = array_rand($this->deviceTemplates, $devicesToCreate);

            if (!is_array($selectedTemplates)) {
                $selectedTemplates = [$selectedTemplates];
            }

            foreach ($selectedTemplates as $index) {
                $template = $this->deviceTemplates[$index];

                $device = new Device();
                $device->setUser($user);
                $device->setName($template['name']);
                $device->setType($template['type']);
                $device->setPowerRating($template['power']);
                $device->setLocation($template['location']);

                // Alterner entre ON et OFF
                $device->setStatus(rand(0, 1) === 1 ? 'ON' : 'OFF');

                $this->em->persist($device);
                $totalDevices++;

                $io->text("  ✓ {$template['name']} ({$template['type']}) - {$template['power']}W - " . $device->getStatus());
            }
        }

        $this->em->flush();

        $io->success("$totalDevices appareils générés avec succès!");

        $io->table(
            ['Statistique', 'Valeur'],
            [
                ['Utilisateurs', count($users)],
                ['Total appareils', $totalDevices],
            ]
        );

        $io->note('Vous pouvez maintenant générer des données de consommation avec: php bin/console app:generate-test-consumption');

        return Command::SUCCESS;
    }
}
