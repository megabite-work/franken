<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use App\Entity\User;
use App\Validator\Exists;
use OpenApi\Attributes as OA;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(
    fields: ['phone'],
    message: 'Bunday foydalanuvchi mavjud',
    errorPath: 'phone',
    entityClass: User::class,
    groups: ['verify']
)]
final readonly class PhoneVerifyDto
{
    public function __construct(
        #[Groups(["verify", "check", "forgot"])]
        #[Assert\NotBlank(groups: ["verify", "check", "forgot"])]
        #[Assert\Regex(pattern: '/^(\+?[1-9]\d{1,14})$/', groups: ["verify", "check", "forgot"])]
        #[Exists(entity: User::class, field: 'phone', groups: ['forgot'])]
        #[OA\Property(type: 'string', example: '+998901234567')]
        public string $phone,
        #[Groups(["check"])]
        #[Assert\NotBlank(groups: ["check"])]
        #[Assert\Regex(pattern: '/^\d{4}$/', groups: ["check"])]
        #[Assert\Length(min: 4, max: 4, groups: ['check'])]
        #[OA\Property(type: 'integer', example: 1234)]
        public ?int $code = null,
    ) {}
}
