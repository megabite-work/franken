<?php

declare(strict_types=1);

namespace App\Dto\Identification;

use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class IdentificationRequestDto
{
    public function __construct(
        #[Groups(['identification'])]
        #[Assert\NotBlank(groups: ['identification'])]
        public string $requestId,
        #[Groups(['identification'])]
        #[Assert\NotBlank(groups: ['identification'])]
        public string $code,
    ) {}
}
