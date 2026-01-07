<?php

namespace App\Command;

use App\Entity\Administrateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Crée un compte administrateur',
)]
class CreateAdminCommand extends Command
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

        $io->title('Création d\'un compte administrateur');

        // Email
        $emailQuestion = new Question('Email: ', 'admin@ecowatt.com');
        $email = $helper->ask($input, $output, $emailQuestion);

        // Mot de passe
        $passwordQuestion = new Question('Mot de passe: ', 'admin123');
        $passwordQuestion->setHidden(true);
        $password = $helper->ask($input, $output, $passwordQuestion);

        // Nom
        $nomQuestion = new Question('Nom: ', 'Admin');
        $nom = $helper->ask($input, $output, $nomQuestion);

        // Prénom
        $prenomQuestion = new Question('Prénom: ', 'Super');
        $prenom = $helper->ask($input, $output, $prenomQuestion);

        // Vérifier si l'email existe déjà
        $existingUser = $this->em->getRepository(Administrateur::class)
            ->findOneBy(['email' => $email]);

        if ($existingUser) {
            $io->error('Un utilisateur avec cet email existe déjà !');
            return Command::FAILURE;
        }

        // Créer l'administrateur
        $admin = new Administrateur();
        $admin->setEmail($email);
        $admin->setNom($nom);
        $admin->setPrenom($prenom);
        $admin->setNiveauAcces('super_admin');

        // Hasher le mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword($admin, $password);
        $admin->setPassword($hashedPassword);

        // Sauvegarder
        $this->em->persist($admin);
        $this->em->flush();

        $io->success('Administrateur créé avec succès !');
        $io->table(
            ['Champ', 'Valeur'],
            [
                ['Email', $email],
                ['Nom', $nom],
                ['Prénom', $prenom],
                ['Niveau', 'super_admin'],
            ]
        );

        return Command::SUCCESS;
    }
}
