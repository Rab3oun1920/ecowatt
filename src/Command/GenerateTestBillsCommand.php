<?php

namespace App\Command;

use App\Entity\Api\User;
use App\Entity\Api\Bill;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:generate-test-bills',
    description: 'Génère des factures de test pour tous les utilisateurs',
)]
class GenerateTestBillsCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Génération de factures de test');

        // Récupérer tous les utilisateurs
        $users = $this->em->getRepository(User::class)->findAll();

        if (empty($users)) {
            $io->error('Aucun utilisateur trouvé dans la base de données!');
            return Command::FAILURE;
        }

        $io->info('Utilisateurs trouvés: ' . count($users));

        $periods = [
            'Janvier 2026',
            'Décembre 2025',
            'Novembre 2025',
            'Octobre 2025',
            'Septembre 2025',
        ];

        $totalBills = 0;

        foreach ($users as $user) {
            $io->section('Utilisateur: ' . $user->getEmail());

            foreach ($periods as $index => $period) {
                // Générer un montant aléatoire entre 25€ et 150€
                $amount = rand(2500, 15000) / 100;

                // Alterner entre PAID et UNPAID
                $status = $index < 2 ? 'UNPAID' : 'PAID';

                $bill = new Bill();
                $bill->setUser($user);
                $bill->setPeriod($period);
                $bill->setTotalAmount($amount);
                $bill->setStatus($status);

                $this->em->persist($bill);
                $totalBills++;

                $io->text("  ✓ Facture $period - " . number_format($amount, 2) . " € - $status");
            }
        }

        $this->em->flush();

        $io->success("$totalBills factures générées avec succès!");

        $io->table(
            ['Statistique', 'Valeur'],
            [
                ['Utilisateurs', count($users)],
                ['Factures par utilisateur', count($periods)],
                ['Total factures', $totalBills],
            ]
        );

        $io->note('Vous pouvez maintenant voir les factures sur http://localhost:8000/user-bills.html');

        return Command::SUCCESS;
    }
}
