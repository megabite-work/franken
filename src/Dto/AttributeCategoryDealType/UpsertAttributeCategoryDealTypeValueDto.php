<?php

declare(strict_types=1);

namespace App\Dto\AttributeCategoryDealType;

use App\Enum\InputType;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UpsertAttributeCategoryDealTypeValueDto
{
    public function __construct(
        #[Groups(['upsert'])]
        #[Assert\NotBlank(groups: ['upsert'])]
        #[Assert\Choice(callback: [InputType::class, 'values'], groups: ['upsert'])]
        public string $type,
        #[Groups(['upsert'])]
        #[Assert\NotBlank(allowNull: true, groups: ['upsert'])]
        #[Assert\All(
            constraints: new Assert\Collection(
                fields: [
                    'title' => [new Assert\NotBlank(groups: ['upsert']), new Assert\Length(max: 255, groups: ['upsert'])],
                    'is_active' => [new Assert\NotNull(groups: ['upsert']), new Assert\Type(type: 'bool', groups: ['upsert'])],
                ],
                groups: ['upsert']
            ),
            groups: ['upsert']
        )]
        #[OA\Property(
            type: 'array',
            items: new OA\Items(
                type: 'object',
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'qiymati'),
                    new OA\Property(property: 'is_active', type: 'boolean', example: true),
                ]
            ),
            nullable: true
        )]
        public array $values,
        #[Groups(['upsert'])]
        #[Assert\NotNull(groups: ['upsert'])]
        public ?bool $hasOtherField = false,
        #[Groups(['upsert'])]
        #[Assert\NotNull(groups: ['upsert'])]
        public ?bool $isActive = false,
        #[Groups(['upsert'])]
        #[Assert\NotNull(groups: ['upsert'])]
        public ?bool $isRequired = true,
    ) {}
}
