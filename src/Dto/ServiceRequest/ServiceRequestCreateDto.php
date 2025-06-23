<?php

declare(strict_types=1);

namespace App\Dto\ServiceRequest;

use App\Entity\Service;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ServiceRequestCreateDto
{
    public function __construct(
        #[Groups(['create'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[Assert\All(
            constraints: [
                new Assert\NotBlank(groups: ['create']),
                new Exists(Service::class, groups: ['create']),
            ],
            groups: ['create']
        )]
        #[OA\Property(type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2, 3])]
        public array $services,
        #[Groups(['create'])]
        #[Assert\NotBlank(groups: ['create'])]
        #[OA\Property(type: 'string', example: 'Gentra Oq, 2023')]
        public string $object,
    ) {
    }
}
