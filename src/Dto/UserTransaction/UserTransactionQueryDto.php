<?php

declare(strict_types=1);

namespace App\Dto\UserTransaction;

use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserTransactionQueryDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Positive]
        #[Exists(entity: 'App\Entity\User', field: 'id')]
        public int $userId,
        #[Assert\Choice(choices: ["input", "output"])]
        public ?string $type = null,
        #[Assert\Choice(choices: ["card", "tariff", "package", "announcement", "service"])]
        public ?string $why = null,
        #[Assert\Choice(choices: ["success", "failed", "pending"])]
        public ?string $status = null,
    ) {}
}
