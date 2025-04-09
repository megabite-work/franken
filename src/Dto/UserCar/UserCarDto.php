<?php

declare(strict_types=1);

namespace App\Dto\UserCar;

use App\Entity\UserCar;

final readonly class UserCarDto
{
    public function __construct(
        public int $id = 1,
        public ?string $model = null,
        public ?string $color = null,
        public ?int $manufacturingYear = null,
        public ?string $autotype = null,
        public ?string $bodyNumber = null,
        public ?string $engineNumber = null,
        public ?string $shassiNumber = null,
        public ?string $regNumber = null,
        public ?string $regDate = null,
        public ?string $division = null,
        public ?string $owner = null,
        public ?string $ownerAddress = null,

    ) {}

    public static function fromEntity(?UserCar $entity): ?static
    {
        return $entity
            ? new static(
                id: $entity->getId(),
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
