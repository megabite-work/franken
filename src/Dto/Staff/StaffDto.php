<?php

declare(strict_types=1);

namespace App\Dto\Staff;

use App\Entity\Staff;
use App\Enum\ModeratorType;
use App\Enum\UserLanguage;
use App\Enum\UserRole;
use OpenApi\Attributes as OA;

final readonly class StaffDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'string', example: 'login')]
        public ?string $login,
        #[OA\Property(type: 'string', example: 'fullName')]
        public ?string $fullName,
        #[OA\Property(type: 'string', enum: UserLanguage::class)]
        public ?UserLanguage $lang,
        #[OA\Property(type: 'string', enum: UserRole::class)]
        public ?UserRole $role,
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive,
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', example: ['value' => 'announement', 'name' => "E'lon joylashtirish"]))]
        public ?array $types,
        #[OA\Property(type: 'string', enum: ModeratorType::class)]
        public ?ModeratorType $type,
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', example: ['value' => 'estate_rent', 'name' => 'Mulk sotuvi']))]
        public ?array $scopes,
        #[OA\Property(type: 'array', items: new OA\Items(type: 'object', example: ['value' => 'estate_rent', 'name' => 'Mulk sotuvi']))]
        public ?string $scopesName,
        #[OA\Property(type: 'integer', example: 10)]
        public ?int $acceptedCount,
        #[OA\Property(type: 'integer', example: 10)]
        public ?int $rejectedCount,
        #[OA\Property(type: 'integer', example: 10)]
        public ?int $count,
        #[OA\Property(type: 'integer', example: 10)]
        public ?int $avgModerationTime,
    ) {}

    public static function fromEntity(?Staff $entity, ?ModeratorType $type = null): ?static
    {
        $avgModerationTime = null;
        $acceptedCount = null;
        $rejectedCount = null;
        $count = null;

        if (ModeratorType::ANNOUNCEMENT === $type) {
            $avgModerationTime = $entity->getAvgAnnouncementModerationTime();
            $acceptedCount = $entity->getAcceptedAnnouncementCount();
            $rejectedCount = $entity->getRejectedAnnouncementCount();
            $count = $entity->getAnnouncementCount();
        } elseif (ModeratorType::SERVICE === $type) {
            $avgModerationTime = $entity->getAvgServiceModerationTime();
            $acceptedCount = $entity->getAcceptedRequestCount();
            $rejectedCount = $entity->getRejectedRequestCount();
            $count = $entity->getRequestCount();
        }

        $types = array_column(array_map(fn($t) => $t->forDto(), $entity->getTypes()), 'label', 'value');
        $scopes = array_column(array_map(fn($s) => $s->forDto(), $entity->getScopes()), 'label', 'value');
        $scopesName = join(', ', $scopes);
        $type = $type ??= $entity->getTypes()[0];
        
        return $entity
            ? new static(
                id: $entity->getId(),
                login: $entity->getLogin(),
                fullName: $entity->getFullName(),
                lang: $entity->getLang(),
                role: $entity->getRole(),
                isActive: $entity->isActive(),
                types: $types,
                type: $type,
                scopes: $scopes,
                scopesName: $scopesName,
                acceptedCount: $acceptedCount,
                rejectedCount: $rejectedCount,
                count: $count,
                avgModerationTime: $avgModerationTime,
            )
            : null;
    }

    public static function forAnnouncement(?Staff $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                fullName: $entity->getFullName(),
                login: null,
                lang: null,
                role: null,
                isActive: null,
                types: null,
                type: null,
                scopes: null,
                scopesName: null,
                acceptedCount: null,
                rejectedCount: null,
                count: null,
                avgModerationTime: null,
            )
            : null;
    }
}
