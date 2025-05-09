<?php

declare(strict_types=1);

namespace App\Dto\MainPage;

use OpenApi\Attributes as OA;

final readonly class MainPageDto
{
    public function __construct(
        #[OA\Property(type: 'object', example: ['sale' => ['count' => 2, 'is_active' => true], 'rent' => ['count' => 2, 'is_active' => true]])]
        public ?array $realEstate,
        #[OA\Property(type: 'object', example: ['sale' => ['count' => 2, 'is_active' => true], 'rent' => ['count' => 0, 'is_active' => false]])]
        public ?array $userCar,
    ) {}

    public static function fromArray(array $data): ?static
    {
        return new static(
            realEstate: $data['realEstate'],
            userCar: $data['userCar'],
        );
    }
}
