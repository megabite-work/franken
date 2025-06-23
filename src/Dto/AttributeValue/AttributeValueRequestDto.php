<?php

declare(strict_types=1);

namespace App\Dto\AttributeValue;

use App\Entity\Attribute;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class AttributeValueRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Exists(Attribute::class, groups: ['create', 'update'])]
        public ?int $attributeId,
        #[Groups(['create', 'update'])]
        #[Assert\Collection(
            fields: [
                'uz' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'ru' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
                'uzc' => [new Assert\NotBlank(groups: ['create', 'update']), new Assert\Length(max: 255, groups: ['create', 'update'])],
            ],
            groups: ['create', 'update']
        )]
        #[OA\Property(type: 'object', example: ['uz' => 'nomlanishi', 'ru' => 'название', 'uzc' => 'title'])]
        public array $title,
    ) {
    }
}
