<?php

declare(strict_types=1);

namespace App\Dto\Value;

use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ValueQueryDto
{
    public function __construct(
        #[Exists('App\Entity\Attribute')]
        public ?int $attributeId = null,
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $title = null,
        #[Assert\Type(type: ['bool'])]
        public bool $withAttribute = false,
    ) {}
}
