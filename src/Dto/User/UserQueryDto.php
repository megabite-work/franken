<?php

declare(strict_types=1);

namespace App\Dto\UserCarAnnouncement;

use App\Doctrine\Paginator\Paginator;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserQueryDto
{
    public function __construct(
        #[Groups(['admin'])]
        #[Assert\Positive(groups: ['admin'])]
        public int $page = 1,
        #[Groups(['admin'])]
        #[Assert\Positive(groups: ['admin'])]
        public int $perPage = Paginator::ITEMS_PER_PAGE
    ) {}
}
