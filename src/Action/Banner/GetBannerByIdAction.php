<?php

declare(strict_types=1);

namespace App\Action\Banner;

use App\Dto\Banner\BannerDto;
use App\Repository\BannerRepository;

final class GetBannerByIdAction
{
    public function __construct(
        private BannerRepository $repo,
    ) {
    }

    public function __invoke(int $id): BannerDto
    {
        return BannerDto::fromEntity(
            $this->repo->find($id)
        );
    }
}
