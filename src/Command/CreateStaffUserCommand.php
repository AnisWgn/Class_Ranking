<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:user:create-staff',
    description: 'Crée un utilisateur avec le rôle admin ou super admin (ligne de commande).',
)]
final class CreateStaffUserCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, 'Adresse e-mail')
            ->addArgument('password', InputArgument::REQUIRED, 'Mot de passe en clair')
            ->addOption('super-admin', null, InputOption::VALUE_NONE, 'Accorder ROLE_SUPER_ADMIN')
            ->addOption('admin', null, InputOption::VALUE_NONE, 'Accorder ROLE_ADMIN');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = (string) $input->getArgument('email');
        $password = (string) $input->getArgument('password');
        $super = (bool) $input->getOption('super-admin');
        $admin = (bool) $input->getOption('admin');

        if (!$super && !$admin) {
            $io->error('Indiquez --admin ou --super-admin.');

            return Command::FAILURE;
        }

        if ($super && $admin) {
            $io->error('Utilisez soit --admin soit --super-admin, pas les deux.');

            return Command::FAILURE;
        }

        $repo = $this->entityManager->getRepository(User::class);
        if (null !== $repo->findOneBy(['email' => $email])) {
            $io->error(sprintf('Un utilisateur avec l’e-mail %s existe déjà.', $email));

            return Command::FAILURE;
        }

        $user = new User();
        $user->setEmail($email);
        $user->setPassword($this->passwordHasher->hashPassword($user, $password));
        $user->setRoles($super ? [User::ROLE_SUPER_ADMIN] : [User::ROLE_ADMIN]);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $io->success(sprintf(
            'Utilisateur créé : %s (%s).',
            $email,
            $super ? 'ROLE_SUPER_ADMIN' : 'ROLE_ADMIN',
        ));

        return Command::SUCCESS;
    }
}
