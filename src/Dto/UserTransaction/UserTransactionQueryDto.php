<?php

declare(strict_types=1);

namespace App\Dto\UserTransaction;

use App\Entity\User;
use App\Entity\UserTransaction;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserTransactionQueryDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Positive]
        #[Exists(entity: User::class)]
        public int $userId,
        #[Assert\Choice(choices: UserTransaction::TYPES)]
        public ?string $type = null,
        #[Assert\Choice(choices: UserTransaction::FORS)]
        public ?string $why = null,
        #[Assert\Choice(choices: UserTransaction::STATUSES)]
        public ?string $status = null,
    ) {}
}
