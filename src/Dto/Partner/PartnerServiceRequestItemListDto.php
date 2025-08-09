<?php

declare(strict_types=1);

namespace App\Dto\Partner;

use App\Dto\Staff\StaffDto;
use App\Dto\User\UserDto;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final class PartnerServiceRequestItemListDto
{
    /** @param PartnerServiceRequestItemDto[] $items */
    public function __construct(
        #[OA\Property(type: 'string', example: 'T5435872')]
        public ?string $slug,
        #[OA\Property(type: 'string', example: 'Toshkent shaxar, Shayhontoxur tumani, Chaman ko’chasi 33/7 uy')]
        public ?string $object,
        #[OA\Property(type: 'object', ref: new Model(type: UserDto::class))]
        public ?object $user,
        #[OA\Property(type: 'object', ref: new Model(type: StaffDto::class))]
        public ?object $moderator,
        #[OA\Property(type: 'string', example: '2025-01-01 00:00:00')]
        public ?\DateTimeInterface $createdAt,
        #[OA\Property(type: 'array', items: new OA\Items(ref: new Model(type: PartnerServiceRequestItemDto::class)))]
        public ?array $items,
    ) {}
}
