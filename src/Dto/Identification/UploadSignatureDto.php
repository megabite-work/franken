<?php

declare(strict_types=1);

namespace App\Dto\Identification;

use App\Entity\Identification;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UploadSignatureDto
{
    public function __construct(
        #[Groups(['signature'])]
        #[Assert\NotBlank(groups: ['signature'])]
        #[Exists(Identification::class, 'requestId', groups: ['signature'])]
        #[OA\Property(type: 'string', example: 'requestId')]
        public string $requestId,
        #[Groups(['signature'])]
        #[Assert\NotBlank(groups: ['signature'])]
        #[OA\Property(type: 'string', format: 'uri', example: 'https://example.com/image.jpg')]
        public string $signature,
    ) {
    }
}
