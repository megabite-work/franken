<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Entity\AnnouncementAccess;
use App\Entity\RealEstateAnnouncement;
use App\Entity\User;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetRealEstateAnnouncementByIdAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, string|null|User $user = null): RealEstateAnnouncementDto|UserCarAnnouncementDto
    {
        $hasAnnouncementAccess = false;
        $announcement = $this->repo->findById($id);

        if ($user) {
            $announcement->setFavorite($user);
            $announcement->incrementView($user);
            $hasAnnouncementAccess = $this->em
                ->getRepository(AnnouncementAccess::class)
                ->hasAnnouncementAccess($announcement, $user);
        }

        $announcement->setHasUserAnnouncementAccess($hasAnnouncementAccess);
        $this->em->flush();

        return $announcement instanceof RealEstateAnnouncement 
            ? RealEstateAnnouncementDto::fromEntityFull($announcement)
            : UserCarAnnouncementDto::fromEntityFull($announcement);
    }
}
