<?php

declare(strict_types=1);

namespace App\Dto\Identification;

use App\Entity\Identification;
use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class IdentificationRequestDto
{
    public function __construct(
        #[Groups(['identification'])]
        #[Assert\NotBlank(groups: ['identification'])]
        #[Exists(Identification::class, 'requestId')]
        public string $requestId,
        #[Groups(['identification'])]
        #[Assert\NotBlank(groups: ['identification'])]
        public string $code,
    ) {}
}
