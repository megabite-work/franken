<?php

declare(strict_types=1);

namespace App\Dto\Staff;

use App\Doctrine\Paginator\Paginator;
use App\Entity\Service;
use App\Enum\ModeratorType;
use Symfony\Component\Validator\Constraints as Assert;

final class ModerationsQueryDto
{
    public function __construct(
        #[Assert\Choice(callback: [ModeratorType::class, 'values'])]
        public ?string $moderatorType = null,
        #[Assert\Choice(choices: Service::TYPES)]
        public ?string $serviceType = null,
        #[Assert\Date]
        public ?string $from = null,
        #[Assert\Date]
        public ?string $to = null,
        public ?string $status = null,
        public ?string $slug = null,
        #[Assert\Positive]
        public int $page = 1,
        #[Assert\Positive]
        public int $perPage = Paginator::ITEMS_PER_PAGE,
    ) {}
}
