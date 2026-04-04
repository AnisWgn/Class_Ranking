<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:user:grant-admin', description: 'Ajoute ROLE_ADMIN à un utilisateur (e-mail).')]
final class GrantAdminCommand extends Command
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, 'E-mail du compte');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = (string) $input->getArgument('email');
        $user = $this->userRepository->findOneBy(['email' => $email]);
        if (!$user instanceof User) {
            $io->error(sprintf('Aucun utilisateur avec l’e-mail « %s ».', $email));

            return Command::FAILURE;
        }

        $roles = $user->getRoles();
        $stored = array_values(array_diff($roles, [User::ROLE_USER]));
        if (!\in_array(User::ROLE_ADMIN, $stored, true)) {
            $stored[] = User::ROLE_ADMIN;
        }
        $user->setRoles($stored);
        $this->entityManager->flush();

        $io->success(sprintf('ROLE_ADMIN accordé à %s.', $email));

        return Command::SUCCESS;
    }
}
