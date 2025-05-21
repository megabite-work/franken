<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Action\UserAnnouncementAccess\CheckUserHasUserAnnouncementAccessAction;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Entity\RealEstateAnnouncement;
use App\Entity\User;
use App\Entity\UserFavorite;
use App\Repository\RealEstateAnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetRealEstateAnnouncementByIdAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private CheckUserHasUserAnnouncementAccessAction $checkUserHasUserAnnouncementAccessAction,
        private RealEstateAnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, ?User $user = null, ?string $deviceToken = null): RealEstateAnnouncementDto
    {
        $realEstateAnnouncement = $this->repo->findById($id);
        $hasUserAnnouncementAccess = false;
        if ($user instanceof User) {
            $isFavorite = $this->em
                ->getRepository(UserFavorite::class)
                ->findOneBy(['user' => $user, 'announcementId' => $id, 'type' => UserFavorite::TYPE_REAL_ESTATE]) ? true : false;
            $realEstateAnnouncement->setIsFavorite($isFavorite);
            $this->incrementView($realEstateAnnouncement, $user);
            $hasUserAnnouncementAccess = ($this->checkUserHasUserAnnouncementAccessAction)($realEstateAnnouncement, $user);
        } else if (!empty($deviceToken)) {
            $realEstateAnnouncement->setViews($realEstateAnnouncement->getViews() + 1);
            $hasUserAnnouncementAccess = ($this->checkUserHasUserAnnouncementAccessAction)($realEstateAnnouncement, $deviceToken);
        }
        
        $realEstateAnnouncement->setHasUserAnnouncementAccess($hasUserAnnouncementAccess);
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
