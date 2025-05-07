<?php

declare(strict_types=1);

namespace App\Dto\MainPage;

use OpenApi\Attributes as OA;

final readonly class MainPageDto
{
    public function __construct(
        #[OA\Property(type: 'object', example: ['sale' => 2, 'rent' => 3])]
        public ?array $realEstate,
        #[OA\Property(type: 'object', example: ['sale' => 2, 'rent' => 3])]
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
