<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\Response\ListResponse;
use App\Repository\RealEstateAnnouncementRepository;

final class GetAllRealEstateAnnouncementsAction
{
    public function __construct(
        private RealEstateAnnouncementRepository $repo,
    ) {}

    public function __invoke(RealEstateAnnouncementQueryDto $dto): ListResponse
    {
        if ($dto->count) {
            $count = $this->repo->countByFilter($dto);
            $data = compact('count');
            $pagination = null;
        } else {
            $paginator = $this->repo->findAllByQuery($dto);
            $data = $paginator->getData();
            $pagination = $paginator->getPagination();

            \array_walk_recursive($data, function (&$entity) {
                $entity = RealEstateAnnouncementDto::fromEntity($entity);
            });
        }

        return new ListResponse($data, $pagination);
    }
}
