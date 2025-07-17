<?php

declare(strict_types=1);

namespace App\Dto\Service;

use App\Doctrine\Paginator\Paginator;
use App\Entity\Service;
use App\Enum\AnnouncementType;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ServiceQueryDto
{
    public function __construct(
        #[Assert\Choice(callback: [AnnouncementType::class, 'values'])]
        public ?string $announcementType = null,
        #[Assert\Length(max: 255)]
        public ?string $title = null,
        #[Assert\Choice(choices: Service::TYPES)]
        public ?string $type = null,
        public ?bool $isActive = null,
        #[Assert\Positive]
        public int $page = 1,
        #[Assert\Positive]
        public int $perPage = Paginator::ITEMS_PER_PAGE,
    ) {}
}
