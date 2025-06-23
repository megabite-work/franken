<?php

declare(strict_types=1);

namespace App\Dto\Suggestion;

use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class SuggestionRequestDto
{
    public function __construct(
        #[Groups(['create'])]
        #[Assert\NotBlank(allowNull: true, groups: ['create'])]
        #[Assert\Regex(pattern: '/^(\+?[1-9]\d{1,14})$/', groups: ['create'])]
        #[OA\Property(type: 'string', example: '+998901234567', nullable: true)]
        public ?string $phone,
        #[Groups(['create'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[Assert\Length(max: 2000, groups: ['create'])]
        #[OA\Property(type: 'string', example: 'Your message here')]
        public ?string $message,
    ) {
    }
}
