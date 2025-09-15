<?php

declare(strict_types=1);

namespace App\Dto\UserCar;

use App\Entity\UserCar;
use OpenApi\Attributes as OA;

final readonly class UserCarDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $id,
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $categoryId,
        #[OA\Property(type: 'string', example: 'Cobalt')]
        public ?string $model,
        #[OA\Property(type: 'string', example: 'Oq')]
        public ?string $color,
        #[OA\Property(type: 'integer', example: 2020)]
        public ?int $manufacturingYear,
        #[OA\Property(type: 'string', example: 'Sedan')]
        public ?string $autotype,
        #[OA\Property(type: 'string', example: 'FGN564264FGN')]
        public ?string $bodyNumber,
        #[OA\Property(type: 'string', example: 'FSFG564264FGN')]
        public ?string $engineNumber,
        #[OA\Property(type: 'string', example: 'FGN56426FGNGN')]
        public ?string $shassiNumber,
        #[OA\Property(type: 'string', example: '5854266')]
        public ?string $regNumber,
        #[OA\Property(type: 'string', example: '10.25.25')]
        public ?string $regDate,
        #[OA\Property(type: 'string', example: 'Tashkent YHXB')]
        public ?string $division,
        #[OA\Property(type: 'float', example: 142)]
        public ?int $leftHour,
        #[OA\Property(type: 'string', example: 'Rahmonov Karimjon')]
        public ?string $owner,
        #[OA\Property(type: 'string', example: 'Toshkent shahar Yunusobod tumani Yunusobod ko\'chasi 45 uy')]
        public ?string $ownerAddress,
    ) {}

    public static function fromEntity(?UserCar $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
                categoryId: $entity->getCategoryId(),
                model: $entity->getModel(),
                color: $entity->getColor(),
                manufacturingYear: $entity->getManufacturingYear(),
                autotype: $entity->getAutoType(),
                bodyNumber: $entity->getBodyNumber(),
                engineNumber: $entity->getEngineNumber(),
                shassiNumber: $entity->getShassiNumber(),
                regNumber: $entity->getRegNumber(),
                regDate: $entity->getRegDate(),
                division: $entity->getDivision(),
                leftHour: $entity->getLeftHour(),
                owner: $entity->getOwner(),
                ownerAddress: $entity->getOwnerAddress(),
            )
            : null;
    }

    public static function fromEntities(?array $entities): ?array
    {
        return $entities
            ? \array_map(
                fn(UserCar $entity) => self::fromEntity($entity),
                $entities
            )
            : null;
    }
}
