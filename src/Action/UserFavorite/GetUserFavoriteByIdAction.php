<?php

declare(strict_types=1);

namespace App\Action\UserFavorite;

use App\Dto\UserFavorite\UserFavoriteDto;
use App\Repository\UserFavoriteRepository;

final class GetUserFavoriteByIdAction
{
    public function __construct(
        private UserFavoriteRepository $repo,
    ) {
    }

    public function __invoke(int $id): UserFavoriteDto
    {
        return UserFavoriteDto::forSearch(
            $this->repo->find($id)
        );
    }
}
