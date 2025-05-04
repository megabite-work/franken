<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Entity\RealEstateAnnouncement;
use App\Entity\User;
use App\Manager\UserAnnouncementAccessManager;
use App\Repository\RealEstateAnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetRealEstateAnnouncementByIdAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserAnnouncementAccessManager $userAnnouncementAccessManager,
        private RealEstateAnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, ?User $user = null, ?string $deviceToken = null): RealEstateAnnouncementDto
    {
        $realEstateAnnouncement = $this->repo->findById($id);
        if ($user instanceof User) {
            $this->incrementView($realEstateAnnouncement, $user);
            $hasUserAnnouncementAccess = $this->userAnnouncementAccessManager
                ->hasUserAnnouncementAccess($realEstateAnnouncement, $user);
        } else if (!empty($deviceToken)) {
            $realEstateAnnouncement->setViews($realEstateAnnouncement->getViews() + 1);
            $hasUserAnnouncementAccess = $this->userAnnouncementAccessManager
                ->hasDeviceTokenAnnouncementAccess($realEstateAnnouncement, $deviceToken);
        }
        $this->em->flush();

        return RealEstateAnnouncementDto::fromEntityFull(
            $realEstateAnnouncement,
            $hasUserAnnouncementAccess
        );
    }

    private function incrementView(RealEstateAnnouncement $announcement, User $user): void
    {
        if (
            $user->getId() === $announcement->getUser()->getId() ||
            \in_array("ROLE_ADMIN", $user->getRoles(), true)
        ) {
            return;
        }

        $announcement->setViews($announcement->getViews() + 1);
    }
}
