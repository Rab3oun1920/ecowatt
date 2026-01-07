<?php

namespace App\Command;

use App\Entity\Client;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-client',
    description: 'Crée un compte client',
)]
class CreateClientCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $helper = $this->getHelper('question');

        $io->title('Création d\'un compte client');

        // Email
        $emailQuestion = new Question('Email: ', 'client@ecowatt.com');
        $email = $helper->ask($input, $output, $emailQuestion);

        // Mot de passe
        $passwordQuestion = new Question('Mot de passe: ', 'client123');
        $passwordQuestion->setHidden(true);
        $password = $helper->ask($input, $output, $passwordQuestion);

        // Nom
        $nomQuestion = new Question('Nom: ', 'Client');
        $nom = $helper->ask($input, $output, $nomQuestion);

        // Prénom
        $prenomQuestion = new Question('Prénom: ', 'Test');
        $prenom = $helper->ask($input, $output, $prenomQuestion);

        // Vérifier si l'email existe déjà
        $existingUser = $this->em->getRepository(Client::class)
            ->findOneBy(['email' => $email]);

        if ($existingUser) {
            $io->error('Un utilisateur avec cet email existe déjà !');
            return Command::FAILURE;
        }

        // Créer le client
        $client = new Client();
        $client->setEmail($email);
        $client->setNom($nom);
        $client->setPrenom($prenom);
        $client->setTelephone('0600000000');
        $client->setAdresse('Adresse test');
        $client->setTypeLogement('appartement');

        // Hasher le mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword($client, $password);
        $client->setPassword($hashedPassword);

        // Sauvegarder
        $this->em->persist($client);
        $this->em->flush();

        $io->success('Client créé avec succès !');
        $io->table(
            ['Champ', 'Valeur'],
            [
                ['Email', $email],
                ['Nom', $nom],
                ['Prénom', $prenom],
            ]
        );

        return Command::SUCCESS;
    }
}
