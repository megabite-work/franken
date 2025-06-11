<?php

declare(strict_types=1);

namespace App\Dto\MainPage;

use App\Entity\Announcement;
use OpenApi\Attributes as OA;

final readonly class MainPageDto
{
    public function __construct(
        #[OA\Property(type: 'object', example: ['sale' => ['count' => 2, 'is_active' => true], 'rent' => ['count' => 2, 'is_active' => true]])]
        public ?array $estate,
        #[OA\Property(type: 'object', example: ['sale' => ['count' => 2, 'is_active' => true], 'rent' => ['count' => 0, 'is_active' => false]])]
        public ?array $car,
    ) {}

    public static function fromArray(array $data): ?static
    {
        return new static(
            estate: $data[Announcement::TYPE_ESTATE],
            car: $data[Announcement::TYPE_CAR],
        );
    }
}
