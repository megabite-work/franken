<?php

declare(strict_types=1);

namespace App\Action\UserCarAnnouncement;

use App\Entity\UserCarAnnouncement;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteUserCarAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id): void
    {
        $userCarAnnouncement = $this->em->find(UserCarAnnouncement::class, $id);
        $this->em->remove($userCarAnnouncement);
        $this->em->flush();
    }
}
