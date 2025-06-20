<?php

declare(strict_types=1);

namespace App\Action\CategoryDealType;

use App\Dto\MainPage\MainPageDto;
use App\Entity\Announcement;
use App\Entity\CategoryDealType;
use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use App\Enum\AnnouncementType;
use App\Repository\CategoryDealTypeRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetMainCategoriesAndDealTypesAction
{
    public function __construct(
        private CategoryDealTypeRepository $repo,
        private EntityManagerInterface $em
    ) {}

    public function __invoke(): MainPageDto
    {
        $categoryDealTypes = $this->repo->findWithMainCategories();
        $data = [];
        
        /** @var CategoryDealType $categoryDealType */
        foreach ($categoryDealTypes as $categoryDealType) {
            $count = 0;
            $categoryType = $categoryDealType->getCategory()->getType();
            $dealType = $categoryDealType->getDealType();

            if ($categoryDealType->isActive()) {
                $discriminator = $categoryType === AnnouncementType::CAR ? UserCarAnnouncement::class : RealEstateAnnouncement::class;
                $announcementRepo = $this->em->getRepository(Announcement::class);
                $count = $announcementRepo->getCountByDealType($dealType, $discriminator);
            }
            
            if (!isset($data[$categoryType->value])) {
                $data[$categoryType->value] = ['category_id' => $categoryDealType->getCategory()->getId()];
            }
            $data[$categoryType->value][$dealType->value] = ['count' => $count, 'isActive' => $categoryDealType->isActive()];
        }

        return MainPageDto::fromArray($data);
    }
}
