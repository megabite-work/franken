<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\AnnouncementAvgDto;
use App\Dto\Announcement\AnnouncementDto;
use App\Entity\AbstractUser;
use App\Entity\User;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetAnnouncementByIdAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
    ) {
    }

    public function __invoke(int $id, string|AbstractUser|null $user = null): AnnouncementDto
    {
        $announcement = $this->repo->findById($id);

        if ($user && $user instanceof User) {
            $announcement->setFavorite($user)
                ->setHasUserAnnouncementAccess($user);
        }
        if (is_string($user) || $user instanceof User) {
            $announcement->incrementView($user);
            $this->em->flush();
        }
        $avg = AnnouncementAvgDto::fromArray($this->repo->getAnnouncementAvgPrice());
        $announcement->setAvg($avg);

        return AnnouncementDto::forShowAction($announcement);
    }
}
