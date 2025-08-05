<?php

declare(strict_types=1);

namespace App\Dto\Staff;

use App\Entity\Staff;
use App\Enum\ModeratorScope;
use App\Enum\ModeratorType;
use OpenApi\Attributes as OA;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(fields: ['login'], message: 'Bunday moderator mavjud', entityClass: Staff::class, groups: ['create'])]
final readonly class StaffRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'fullName')]
        public string $fullName,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(min: 3, max: 30, groups: ['create', 'update'])]
        #[Assert\Regex(
            pattern: '/^[a-zA-Z0-9_-]{3,20}$/',
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'string', example: 'login', nullable: true)]
        public string $login,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Type('array', groups: ['create', 'update'])]
        #[Assert\All([
            new Assert\Choice(callback: [ModeratorType::class, 'values']),
        ])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string', enum: ModeratorType::VALUES, example: ModeratorType::SERVICE->value))]
        public array $types,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Type('array', groups: ['create', 'update'])]
        #[Assert\All([
            new Assert\Choice(callback: [ModeratorScope::class, 'values']),
        ])]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string', enum: ModeratorScope::VALUES, example: ModeratorScope::CAR_RENT->value))]
        public array $scopes,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\Length(min: 8, max: 64, groups: ['create', 'update'])]
        #[Assert\Regex(
            pattern: '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@#$%^&*()_+=!?]).{8,}$/',
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'string', example: 'P@assword25')]
        public ?string $password,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\EqualTo(propertyPath: 'password', groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'P@assword25')]
        public ?string $passwordConfirmation,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[OA\Property(type: 'boolean', example: true)]
        public ?bool $isActive = true,
    ) {}

    public function scopes()
    {
        return array_map(fn(string $scope) => ModeratorScope::tryFrom($scope), $this->scopes);
    }

    public function types()
    {
        return array_map(fn(string $type) => ModeratorType::tryFrom($type), $this->types);
    }
}
