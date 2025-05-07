<?php

declare(strict_types=1);

namespace App\Action\CategoryService;

use App\Dto\MainPage\MainPageDto;
use App\Entity\RealEstateAnnouncement;
use App\Entity\Service;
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
        $services = $this->em->getRepository(Service::class)->findBy(['isMain' => true]);
        $categories = ['realEstate' => RealEstateAnnouncement::class, 'userCar' => UserCarAnnouncement::class];
        $data = [];

        foreach ($categories as $key => $announcementType) {
            foreach ($services as $service) {
                $serviceKey = $service->getKey() === 'I' ? 'rent' : 'sale';
                $data[$key][$serviceKey] = $this->em
                    ->getRepository($announcementType)
                    ->getCountByServiceId($service->getId());
            }
        }

        return MainPageDto::fromArray($data);
    }
}
