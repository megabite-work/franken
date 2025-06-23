<?php

declare(strict_types=1);

namespace App\Dto\UserFavorite;

final readonly class UserFavoriteQueryDto
{
    public function __construct(
        public bool $isSearch = false,
    ) {
    }
}
