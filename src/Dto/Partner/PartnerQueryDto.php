<?php

declare(strict_types=1);

namespace App\Dto\Partner;

use App\Doctrine\Paginator\Paginator;
use App\Enum\AnnouncementType;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class PartnerQueryDto
{
    public function __construct(
        #[Assert\Choice(callback: [AnnouncementType::class, 'values'])]
        public ?string $serviceType = null,
        #[Assert\Date]
        public ?string $from = null,
        #[Assert\Date]
        public ?string $to = null,
        #[Assert\Choice(choices: ['ASC', 'DESC'])]
        public ?string $sort = 'DESC',
        #[Assert\Positive]
        public int $page = 1,
        #[Assert\Positive]
        public int $perPage = Paginator::ITEMS_PER_PAGE,
    ) {
    }
}
