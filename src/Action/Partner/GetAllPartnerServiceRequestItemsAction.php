<?php

declare(strict_types=1);

namespace App\Action\Partner;

use App\Dto\Partner\PartnerServiceRequestItemDto;
use App\Dto\Partner\PartnerServiceRequestItemListDto;
use App\Dto\Partner\PartnerServiceRequestItemQueryDto;
use App\Dto\Response\ListResponse;
use App\Dto\Staff\StaffDto;
use App\Dto\User\UserDto;
use App\Repository\ServiceRequestItemRepository;

final class GetAllPartnerServiceRequestItemsAction
{
    public function __construct(
        private ServiceRequestItemRepository $repo,
    ) {
    }

    public function __invoke(int $id, PartnerServiceRequestItemQueryDto $dto): ListResponse
    {
        $paginator = $this->repo->findAllPartnerServiceRequestItemsByQuery($id, $dto);
        $data = $paginator->getData();
        $res = [];
        
        /** @var \App\Entity\ServiceRequestItem $item */
        foreach ($data as $item) {
            $slug = $item->getServiceRequest()->getSlug();
            $id = $item->getId();

            if ($slug && !isset($res[$slug])) {
                $res[$slug] = new PartnerServiceRequestItemListDto(
                    slug: $slug,
                    object: $item->getServiceRequest()->getObject(),
                    user: UserDto::fromEntity($item->getServiceRequest()->getUser()),
                    moderator: StaffDto::forAnnouncement($item->getServiceRequest()->getModerator()),
                    createdAt: $item->getCreatedAt(),
                    items: [],
                );
            }

            if ($id && !isset($res[$slug]->items[$id])) {
                $res[$slug]->items[$id] = PartnerServiceRequestItemDto::fromEntity($item);
            }
            
        }

        return new ListResponse($res, $paginator->getPagination());
    }
}
