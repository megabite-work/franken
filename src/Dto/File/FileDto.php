<?php

declare(strict_types=1);

namespace App\Dto\File;

use App\Entity\File;

final class FileDto
{
    public function __construct(
        public ?int $id,
        public ?string $originalName,
        public ?string $fileName,
        public ?string $path,
        public ?string $size,
        public ?string $mimeType,
        public ?string $title,
        public ?string $subtype,
    ) {
    }

    public static function fromEntity(?File $entity): ?static
    {
        return $entity
        ? new static(
            id: $entity->getId(),
            originalName: $entity->getOriginalName(),
            fileName: $entity->getFileName(),
            path: $entity->getPath(),
            size: $entity->getSizeInMb(),
            mimeType: $entity->getMimeType(),
            title: $entity->getTitle(),
            subtype: $entity->getSubtype(),
        )
        : null;
    }
}
