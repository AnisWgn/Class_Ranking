<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\User;
use Symfony\Component\Asset\Packages;

final class AvatarUrlResolver
{
    public function __construct(
        private readonly Packages $packages,
    ) {
    }

    public function resolve(User $user): string
    {
        $ref = $user->getAvatarPublicReference();
        if (str_starts_with($ref, 'http://') || str_starts_with($ref, 'https://')) {
            return $ref;
        }

        return $this->packages->getUrl($ref);
    }
}
