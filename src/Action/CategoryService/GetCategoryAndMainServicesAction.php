<?php

declare(strict_types=1);

namespace App\Action\CategoryService;

use App\Dto\CategoryServiceEntity\CategoryServiceEntityDto;
use App\Dto\Response\ListResponse;
use App\Entity\CategoryServiceEntity;
use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use App\Repository\CategoryServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetCategoryAndMainServicesAction
{
    public function __construct(
        private CategoryServiceEntityRepository $repo,
        private EntityManagerInterface $em
    ) {}

    public function __invoke(): ListResponse
    {
        $services = $this->repo->findMainServices();

        \array_walk_recursive($services, function (CategoryServiceEntity &$entity) {
            $announcementCount = null;

            if ($entity->getIsActive()) {
                $entityName = $entity->getCategory()->getTitle()['uz'] === 'Transport' ? UserCarAnnouncement::class : RealEstateAnnouncement::class;
                $announcementCount = $this->em
                    ->getRepository($entityName)
                    ->getCountByServiceId($entity->getService()->getId());
            }

            $entity = CategoryServiceEntityDto::fromEntity($entity, $announcementCount);
        });

        return new ListResponse($services);
    }
}
