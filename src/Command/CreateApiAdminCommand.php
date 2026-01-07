<?php

namespace App\Command;

use App\Entity\Api\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-api-admin',
    description: 'Crée un administrateur pour l\'API EcoWatt',
)]
class CreateApiAdminCommand extends Command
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

        $io->title('Création d\'un administrateur API EcoWatt');

        // Email
        $emailQuestion = new Question('Email: ', 'admin@ecowatt.com');
        $email = $helper->ask($input, $output, $emailQuestion);

        // Vérifier si l'email existe déjà
        $existingUser = $this->em->getRepository(User::class)
            ->findOneBy(['email' => $email]);

        if ($existingUser) {
            $io->warning('Un utilisateur avec cet email existe déjà !');

            if ($io->confirm('Voulez-vous le transformer en administrateur?', false)) {
                $existingUser->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
                $this->em->flush();

                $io->success('L\'utilisateur a été promu administrateur !');
                $io->table(
                    ['Champ', 'Valeur'],
                    [
                        ['ID', $existingUser->getId()],
                        ['Email', $existingUser->getEmail()],
                        ['Username', $existingUser->getUsername()],
                        ['Prénom', $existingUser->getFirstName()],
                        ['Nom', $existingUser->getLastName()],
                        ['Rôles', implode(', ', $existingUser->getRoles())],
                    ]
                );
                return Command::SUCCESS;
            }

            return Command::FAILURE;
        }

        // Username
        $usernameQuestion = new Question('Username: ', 'admin');
        $username = $helper->ask($input, $output, $usernameQuestion);

        // Mot de passe
        $passwordQuestion = new Question('Mot de passe: ', 'admin123');
        $passwordQuestion->setHidden(true);
        $passwordQuestion->setHiddenFallback(false);
        $password = $helper->ask($input, $output, $passwordQuestion);

        // Prénom
        $prenomQuestion = new Question('Prénom: ', 'Admin');
        $prenom = $helper->ask($input, $output, $prenomQuestion);

        // Nom
        $nomQuestion = new Question('Nom: ', 'EcoWatt');
        $nom = $helper->ask($input, $output, $nomQuestion);

        // Créer l'administrateur
        $admin = new User();
        $admin->setEmail($email);
        $admin->setUsername($username);
        $admin->setFirstName($prenom);
        $admin->setLastName($nom);
        $admin->setRoles(['ROLE_USER', 'ROLE_ADMIN']);

        // Hasher le mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword($admin, $password);
        $admin->setPassword($hashedPassword);

        // Sauvegarder
        $this->em->persist($admin);
        $this->em->flush();

        $io->success('Administrateur créé avec succès !');

        $io->section('Informations de connexion');
        $io->table(
            ['Champ', 'Valeur'],
            [
                ['ID', $admin->getId()],
                ['Email', $email],
                ['Username', $username],
                ['Mot de passe', $password],
                ['Prénom', $prenom],
                ['Nom', $nom],
                ['Rôles', 'ROLE_USER, ROLE_ADMIN'],
            ]
        );

        $io->note([
            'Vous pouvez maintenant vous connecter sur:',
            'http://localhost:8000/login.html',
            '',
            'Utilisez l\'email ou le username avec le mot de passe pour vous connecter.',
        ]);

        return Command::SUCCESS;
    }
}
