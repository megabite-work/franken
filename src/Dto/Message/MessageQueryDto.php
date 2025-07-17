<?php

declare(strict_types=1);

namespace App\Dto\Message;

use App\Doctrine\Paginator\Paginator;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class MessageQueryDto
{
    public function __construct(
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Length(max: 255)]
        public ?string $title = null,
        #[Assert\Positive]
        public int $page = 1,
        #[Assert\Positive]
        public int $perPage = Paginator::ITEMS_PER_PAGE,
    ) {}
}
