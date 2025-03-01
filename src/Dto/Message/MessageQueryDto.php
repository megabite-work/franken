<?php

declare(strict_types=1);

namespace App\Dto\Message;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class MessageQueryDto
{
    public function __construct(
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Type(type: ['string', 'null'])]
        public ?string $title = null,
    ) {}
}
