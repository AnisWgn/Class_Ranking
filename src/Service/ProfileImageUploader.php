<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class ProfileImageUploader
{
    private const RELATIVE_DIR = 'uploads/profiles';

    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public function upload(UploadedFile $file, int $userId): string
    {
        $dir = $this->projectDir.'/public/'.self::RELATIVE_DIR;
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?: 'jpg';
        if (!\in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            $ext = 'jpg';
        }

        $filename = sprintf('user-%d-%s.%s', $userId, bin2hex(random_bytes(6)), $ext);

        $file->move($dir, $filename);

        return $filename;
    }

    public function deleteFile(?string $filename): void
    {
        if (null === $filename || '' === $filename) {
            return;
        }
        $safe = basename($filename);
        $path = $this->projectDir.'/public/'.self::RELATIVE_DIR.'/'.$safe;
        if (is_file($path)) {
            unlink($path);
        }
    }
}
