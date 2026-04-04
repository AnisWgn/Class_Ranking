<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class)]
final class RecordUserLastLoginListener
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function __invoke(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();
        if (!$user instanceof User || null === $user->getId()) {
            return;
        }

        $managed = $this->userRepository->find($user->getId());
        if (null === $managed) {
            return;
        }

        $managed->setLastLoginAt(new \DateTimeImmutable());
        $ip = $event->getRequest()->getClientIp();
        $managed->setLastLoginIp('' !== (string) $ip ? $ip : null);

        $this->entityManager->flush();
    }
}
