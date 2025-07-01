<?php

declare(strict_types=1);

namespace App\Dto\UserTransaction;

use App\Doctrine\Paginator\Paginator;
use App\Entity\Tariff;
use App\Entity\User;
use App\Entity\UserTransaction;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserTransactionQueryDto
{
    public function __construct(
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Positive]
        #[Exists(entity: User::class)]
        public ?int $userId = null,
        #[Assert\Choice(choices: UserTransaction::TYPES)]
        public ?string $type = null,
        #[Assert\Choice(choices: Tariff::TYPES)]
        public ?string $why = null,
        #[Assert\Choice(choices: UserTransaction::STATUSES)]
        public ?string $status = null,
        #[Assert\Date]
        public ?string $from = null,
        #[Assert\Date]
        public ?string $to = null,
        #[Assert\Positive]
        public int $page = 1,
        #[Assert\Positive]
        public int $perPage = Paginator::ITEMS_PER_PAGE,
    ) {}
}
