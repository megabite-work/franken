<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Entity\Announcement;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteRealEstateAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id): void
    {
        $announcement = $this->em->find(Announcement::class, $id);
        $this->em->remove($announcement);
        $this->em->flush();
    }
}
