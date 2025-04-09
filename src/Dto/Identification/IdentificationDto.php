<?php

declare(strict_types=1);

namespace App\Dto\Identification;

use App\Entity\Identification;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;

final readonly class IdentificationDto
{
    public function __construct(
        #[Groups(['identification'])]
        #[OA\Property(type: 'string', example: 'sdfg84bsggv84xsad8fx4')]
        public ?string $requestId = null,
        #[Groups(['identification'])]
        #[OA\Property(type: 'integer', example: 1200)]
        public ?int $ttl = null,
        #[Groups(['identification'])]
        #[OA\Property(type: 'string', example: '10.25.65.98')]
        public ?string $ip = null,
        #[Groups(['identification'])]
        #[OA\Property(type: 'string', example: 'base64_encoded_string')]
        public ?string $client = null,
        public ?string $identifierCode = null,
        public ?string $identifier = null,
        public ?string $firstName = null,
        public ?string $lastName = null,
        public ?string $middleName = null,
        public ?string $birthDate = null,
        public ?string $gender = null,
        public ?string $passport = null,
        public ?string $passportIssuedBy = null,
        public ?string $passportIssuedDate = null,
        public ?string $permanentAddress = null,
    ) {}

    public static function forInitialize(?Identification $entity, ?string $client = null): ?static
    {
        return $entity
            ? new static(
                requestId: $entity->getRequestId(),
                ttl: $entity->getExpireTtl(),
                ip: $entity->getIp(),
                client: $client,
            )
            : null;
    }

    public static function fromEntity(?Identification $entity): ?static
    {
        return $entity
            ? new static(
                identifier: $entity->getIdentifier(),
                identifierCode: $entity->getIdentifierCode(),
                firstName: $entity->getFirstName(),
                lastName: $entity->getLastName(),
                middleName: $entity->getMiddleName(),
                birthDate: $entity->getBirthDate(),
                gender: $entity->getGender(),
                passport: $entity->getPassport(),
                passportIssuedBy: $entity->getPassportIssuedBy(),
                passportIssuedDate: $entity->getPassportIssuedDate(),
                permanentAddress: $entity->getPermanentAddress(),
            )
            : null;
    }
}
