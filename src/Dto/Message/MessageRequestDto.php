<?php

declare(strict_types=1);

namespace App\Dto\Message;

use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;;

final readonly class MessageRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        public string $title = 'Premium',
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        public string $image = 'https://via.placeholder.com/150',
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        public string $body = 'Lorem ipsum dolor sit amet.',
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Type(types: ['bool'], groups: ['create', 'update'])]
        public bool $isPublished = false,
    ) {}
}
