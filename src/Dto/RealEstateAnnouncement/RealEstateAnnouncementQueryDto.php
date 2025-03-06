<?php

declare(strict_types=1);

namespace App\Dto\RealEstateAnnouncement;

use App\Validator\Exists;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class RealEstateAnnouncementQueryDto
{
    public function __construct(
        #[Exists('App\Entity\Category')]
        public ?int $categoryId = null,
        #[Exists('App\Entity\Service')]
        public ?int $serviceId = null,
    ) {}
}
