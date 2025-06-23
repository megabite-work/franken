<?php

declare(strict_types=1);

namespace App\Dto\Message;

use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class MessageRequestDto
{
    public function __construct(
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'Premium')]
        public string $title,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[Assert\Length(max: 255, groups: ['create', 'update'])]
        #[OA\Property(type: 'string', format: 'uri', example: 'https://via.placeholder.com/150')]
        public string $image,
        #[Groups(['create', 'update'])]
        #[Assert\NotBlank(groups: ['create', 'update'])]
        #[OA\Property(type: 'string', example: 'Lorem ipsum dolor sit amet.')]
        public string $body,
        #[Groups(['create', 'update'])]
        #[OA\Property(type: 'boolean', example: false)]
        public ?bool $isPublished = false,
    ) {
    }
}
