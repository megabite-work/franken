<?php

declare(strict_types=1);

namespace App\Action\Banner;

use App\Dto\Banner\BannerDto;
use App\Dto\Banner\BannerQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\BannerRepository;

final class GetAllBannerAction
{
    public function __construct(
        private BannerRepository $repo,
    ) {}

    public function __invoke(BannerQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = BannerDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }
}
