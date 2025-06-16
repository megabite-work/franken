<?php

namespace App\Factory;

use App\Entity\File;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class FileFactory extends PersistentProxyObjectFactory
{
    public static function class(): string
    {
        return File::class;
    }

    public function image(string $targetClass, int $targetId, ?string $subtype = null, ?string $title = null): self
    {
        return $this->with([
            'targetClass' => $targetClass,
            'targetId' => $targetId,
            'subtype' => $subtype,
            'title' => $title,
        ]);
    }

    public function video(string $targetClass, int $targetId): self
    {
        $filename = sprintf('%s.mp4', uniqid());

        return $this->with([
            'originalName' => self::faker()->word() . '.mp4',
            'fileName' => $filename,
            'mimeType' => 'video/mp4',
            'targetClass' => $targetClass,
            'targetId' => $targetId,
        ]);
    }

    protected function defaults(): array|callable
    {
        $filename = \sprintf('%s.png', uniqid());

        return [
            'originalName' => self::faker()->word() . '.png',
            'fileName' => $filename,
            'path' => self::faker()->imageUrl(640, 480, 'business'),
            'size' => self::faker()->numberBetween(100_000, 2_000_000),
            'mimeType' => 'image/jpeg',
            'title' => self::faker()->sentence(3),
            'targetClass' => null,
            'targetId' => null,
            'subtype' => null,
        ];
    }

    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Identification $identification): void {})
        ;
    }
}
