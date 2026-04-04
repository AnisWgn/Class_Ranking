<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\AdminAuditLog;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

final class AdminAuditLogWriter
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly Security $security,
        private readonly AdminAuditEntityDescriptor $descriptor,
    ) {
    }

    public function log(string $action, object $entity): void
    {
        $info = $this->descriptor->describe($entity);
        $log = new AdminAuditLog();
        $log->setCreatedAt(new \DateTimeImmutable());
        $log->setAction($action);
        $log->setEntityFqcn($info['fqcn']);
        $log->setEntityShortName($info['shortName']);
        $log->setEntityId($info['id']);
        $log->setEntityLabel($info['label']);

        $actor = $this->security->getUser();
        if ($actor instanceof User) {
            $log->setActor($actor);
            $log->setActorEmail($actor->getEmail());
        } else {
            $log->setActor(null);
            $log->setActorEmail(null !== $actor ? $actor->getUserIdentifier() : null);
        }

        $this->entityManager->persist($log);
        $this->entityManager->flush();
    }
}
