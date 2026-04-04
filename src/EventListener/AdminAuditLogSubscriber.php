<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Entity\AdminAuditLog;
use App\Service\AdminAuditLogWriter;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityPersistedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityDeletedEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final class AdminAuditLogSubscriber
{
    public function __construct(
        private readonly AdminAuditLogWriter $writer,
    ) {
    }

    #[AsEventListener(event: AfterEntityPersistedEvent::class)]
    public function onAfterPersist(AfterEntityPersistedEvent $event): void
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof AdminAuditLog) {
            return;
        }

        $this->writer->log(AdminAuditLog::ACTION_CREATE, $entity);
    }

    #[AsEventListener(event: AfterEntityUpdatedEvent::class)]
    public function onAfterUpdate(AfterEntityUpdatedEvent $event): void
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof AdminAuditLog) {
            return;
        }

        $this->writer->log(AdminAuditLog::ACTION_UPDATE, $entity);
    }

    #[AsEventListener(event: BeforeEntityDeletedEvent::class)]
    public function onBeforeDelete(BeforeEntityDeletedEvent $event): void
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof AdminAuditLog) {
            return;
        }

        $this->writer->log(AdminAuditLog::ACTION_DELETE, $entity);
    }
}
