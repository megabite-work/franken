<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\AnnouncementDto;
use App\Entity\User;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class GetAnnouncementByIdAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, string|null|User $user = null): AnnouncementDto
    {
        $announcement = $this->repo->findById($id);

        if ($user) {
            $announcement->setFavorite($user)
                ->setHasUserAnnouncementAccess($user);
        }
        
        $announcement->incrementView($user);
        $this->em->flush();

        return AnnouncementDto::forShowAction($announcement);
    }
}
