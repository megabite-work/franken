<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Dto\Announcement\AnnouncementDto;
use App\Entity\AnnouncementAccess;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class AnnouncementAccessDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'object', ref: new Model(type: AnnouncementDto::class))]
        public ?object $announcement,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $startedAt,
    ) {}

    public static function fromEntity(?AnnouncementAccess $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                announcement: AnnouncementDto::forListAction($entity->getAnnouncement()),
                startedAt: $entity->getCreatedAt(),
            )
            : null;
    }

    public static function fromEntities(array $entities = []): array
    {
        return array_map(
            fn(AnnouncementAccess $entity): AnnouncementAccessDto => static::fromEntity($entity),
            $entities
        );
    }
}
