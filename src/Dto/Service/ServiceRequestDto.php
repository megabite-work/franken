<?php

declare(strict_types=1);

namespace App\Dto\Service;

use App\Entity\Category;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ServiceRequestDto
{
    public function __construct(
        #[Groups(['sync'])]
        #[Assert\Count(min: 1, groups: ['sync'])]
        #[Assert\All(
            constraints: [
                new Exists(Category::class, groups: ['sync'])
            ],
            groups: ['sync']
        )]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2, 3])]
        public ?array $categoryIds,
        #[Groups(['create', 'update'])]
        #[Assert\Collection(
            fields: [
                'uz' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'ru' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'uzc' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'object', example: ['uz' => 'xizmat', 'ru' => 'сервис', 'uzc' => 'service'])]
        public ?array $title,
        #[Groups(['create', 'update'])]
        #[Assert\Collection(
            fields: [
                'uz' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'ru' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'uzc' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'object', example: ['uz' => 'Lorem ipsum dolor sit amet.', 'ru' => 'Lorem ipsum dolor sit amet.', 'uzc' => 'Lorem ipsum dolor sit amet.'])]
        public ?array $description,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        public ?string $image = 'https://via.placeholder.com/150',
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create', 'update'])]
        #[Assert\PositiveOrZero(groups: ['create', 'update'])]
        public ?float $price = 10000,
        #[Groups(['create', 'update'])]
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $isMain = false,
        #[Groups(['create', 'update'])]
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $isActive = false,
    ) {}
}
