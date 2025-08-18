<?php

declare(strict_types=1);

namespace App\Dto\User;

use App\Doctrine\Paginator\Paginator;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserQueryDto
{
    public function __construct(
        #[Groups(['admin'])]
        #[Assert\Date(groups: ['admin'])]
        public ?string $dateFrom = null,
        #[Groups(['admin'])]
        #[Assert\Date(groups: ['admin'])]
        public ?string $dateTo = null,
        #[Groups(['admin'])]
        public ?float $usedBalanceFrom = null,
        #[Groups(['admin'])]
        public ?float $usedBalanceTo = null,
        #[Groups(['admin'])]
        public ?float $balanceFrom = null,
        #[Groups(['admin'])]
        public ?float $balanceTo = null,
        #[Groups(['admin'])]
        public ?bool $isIdentified = null,
        #[Groups(['admin'])]
        public ?bool $isEnabledPushNotification = null,
        #[Groups(['admin'])]
        #[Assert\Positive(groups: ['admin'])]
        public int $page = 1,
        #[Groups(['admin'])]
        #[Assert\Positive(groups: ['admin'])]
        public int $perPage = Paginator::ITEMS_PER_PAGE,
    ) {}
}
