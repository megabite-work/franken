<?php

declare(strict_types=1);

namespace App\Dto\ServiceRequest;

use App\Doctrine\Paginator\Paginator;
use App\Entity\Service;
use App\Entity\ServiceRequestItem;
use App\Entity\User;
use App\Enum\AnnouncementType;
use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final class ServiceRequestQueryDto
{
    public function __construct(
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Positive]
        #[Exists(entity: User::class)]
        public ?int $userId = null,
        #[Assert\Choice(callback: [AnnouncementType::class, 'values'])]
        public ?string $announcementType = null,
        #[Assert\Choice(choices: Service::TYPES)]
        public ?string $serviceType = null,
        #[Assert\Choice(choices: ServiceRequestItem::STATUSES)]
        public ?string $status = null,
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
    ) {}
}
