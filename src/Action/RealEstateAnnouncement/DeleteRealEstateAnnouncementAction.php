<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Entity\RealEstateAnnouncement;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteRealEstateAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id): void
    {
        $realEstateAnnouncement = $this->em->find(RealEstateAnnouncement::class, $id);
        $this->em->remove($realEstateAnnouncement);
        $this->em->flush();
    }
}
