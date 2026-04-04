<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Article;
use App\Entity\Media;
use App\Entity\User;

/**
 * Libellé lisible et identifiant pour le journal d’audit.
 */
final class AdminAuditEntityDescriptor
{
    public function describe(object $entity): array
    {
        $fqcn = $entity::class;
        $short = (new \ReflectionClass($entity))->getShortName();
        $id = $this->extractId($entity);
        $label = $this->extractLabel($entity);

        return [
            'fqcn' => $fqcn,
            'shortName' => $short,
            'id' => $id,
            'label' => $label,
        ];
    }

    private function extractId(object $entity): ?string
    {
        if (!method_exists($entity, 'getId')) {
            return null;
        }
        $id = $entity->getId();

        return null !== $id ? (string) $id : null;
    }

    private function extractLabel(object $entity): ?string
    {
        return match (true) {
            $entity instanceof User => $entity->getEmail(),
            $entity instanceof Article => $entity->getTitle(),
            $entity instanceof Media => $entity->getPublicWebPath() ?: ($entity->getRemoteUrl() ?? $entity->getFileName() ?? '?'),
            default => $this->extractId($entity),
        };
    }
}
