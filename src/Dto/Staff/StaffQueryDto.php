<?php

declare(strict_types=1);

namespace App\Dto\Staff;

use App\Doctrine\Paginator\Paginator;
use App\Enum\ModeratorType;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class StaffQueryDto
{
    public function __construct(
        #[Assert\Choice(callback: [ModeratorType::class, 'values'])]
        public string $moderatorType,
        #[Assert\Choice(choices: ['ASC', 'DESC'])]
        public ?string $sort = 'DESC',
        #[Assert\Positive]
        public int $page = 1,
        #[Assert\Positive]
        public int $perPage = Paginator::ITEMS_PER_PAGE,
    ) {
    }
}
