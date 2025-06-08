<?php

declare(strict_types=1);

namespace App\Action\CategoryService;

use App\Dto\MainPage\MainPageDto;
use App\Entity\Announcement;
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

    public function __invoke(): MainPageDto
    {
        $categoryServices = $this->repo->findMainServices();
        $data = [];

        foreach ($categoryServices as $categoryService) {
            $count = 0;
            $categoryKey = $categoryService->getCategory()->getTitle()['uz'] === 'Transport' ? Announcement::TYPE_CAR : Announcement::TYPE_ESTATE;
            $serviceKey = $categoryService->getService()->getKey() === 'I' ? 'rent' : 'sale';

            if ($categoryService->isActive()) {
                $entityName = $categoryKey === Announcement::TYPE_CAR ? UserCarAnnouncement::class : RealEstateAnnouncement::class;
                $count = $this->em
                    ->getRepository($entityName)
                    ->getCountByServiceId($categoryService->getService()->getId());
            }

            $data[$categoryKey][$serviceKey] = ['count' => $count, 'isActive' => $categoryService->isActive()];
        }

        return MainPageDto::fromArray($data);
    }
}
