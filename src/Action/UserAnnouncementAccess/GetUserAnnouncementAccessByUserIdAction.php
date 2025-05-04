<?php

declare(strict_types=1);

namespace App\Action\UserAnnouncementAccess;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\Response\ListResponse;
use App\Dto\UserAnnouncementAccess\UserAnnouncementAccessDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Entity\User;
use App\Entity\UserAnnouncementAccess;
use App\Repository\RealEstateAnnouncementRepository;
use App\Repository\UserAnnouncementAccessRepository;
use App\Repository\UserCarAnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetUserAnnouncementAccessByUserIdAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserAnnouncementAccessRepository $repo,
        private RealEstateAnnouncementRepository $realEstateAnnouncementRepository,
        private UserCarAnnouncementRepository $userCarAnnouncementRepository
    ) {}

    public function __invoke(int $id): ListResponse
    {
        $user = $this->em->getReference(User::class, $id);
        $realEstates = [];
        $userCars = [];
        $data = $this->repo->findBy(['user' => $user]);

        foreach ($data as $access) {
            if ($access->getType() === UserAnnouncementAccess::TYPE_REAL_ESTATE) {
                $realEstates[] = $access->getAnnouncementId();
            } else {
                $userCars[] = $access->getAnnouncementId();
            }
        }

        $realEstateAnnouncements = $this->realEstateAnnouncementRepository->findAllIndexedById($realEstates);
        $userCarAnnouncements = $this->userCarAnnouncementRepository->findAllIndexedById($userCars);

        \array_walk_recursive($data, function (&$entity) use ($realEstateAnnouncements, $userCarAnnouncements) {
            $announcement = null;
            if ($entity->getType() === UserAnnouncementAccess::TYPE_REAL_ESTATE) {
                $announcement = $realEstateAnnouncements[$entity->getAnnouncementId()]
                    ? RealEstateAnnouncementDto::fromEntity($realEstateAnnouncements[$entity->getAnnouncementId()])
                    : null;
            } else {
                $announcement = $userCarAnnouncements[$entity->getAnnouncementId()]
                    ? UserCarAnnouncementDto::fromEntity($userCarAnnouncements[$entity->getAnnouncementId()])
                    : null;
            }

            $entity = UserAnnouncementAccessDto::fromEntity($entity, $announcement);
        });

        return new ListResponse($data);
    }
}
