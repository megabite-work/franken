<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Entity\AnnouncementAccess;
use App\Entity\RealEstateAnnouncement;
use App\Entity\User;
use App\Entity\UserFavorite;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetRealEstateAnnouncementByIdAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, string|null|User $user = null): RealEstateAnnouncementDto
    {
        $hasAnnouncementAccess = false;
        $announcement = $this->repo->findById($id);

        if ($user) {
            $isFavorite = $user instanceof User && $this->em
                ->getRepository(UserFavorite::class)
                ->findOneBy(['user' => $user, 'announcementId' => $id, 'type' => UserFavorite::TYPE_REAL_ESTATE]) ? true : false;
            $announcement->setFavorite($isFavorite);
            $announcement->incrementView($user);
            $hasAnnouncementAccess = $this->em
                ->getRepository(AnnouncementAccess::class)
                ->hasAnnouncementAccess($announcement, $user);
        }

        $announcement->setHasUserAnnouncementAccess($hasAnnouncementAccess);
        $this->em->flush();

        return RealEstateAnnouncementDto::fromEntityFull(
            $realEstateAnnouncement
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
