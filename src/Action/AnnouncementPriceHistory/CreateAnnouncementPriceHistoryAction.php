<?php

declare(strict_types=1);

namespace App\Action\AnnouncementPriceHistory;

use App\Entity\AnnouncementPriceHistory;
use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use Doctrine\ORM\EntityManagerInterface;

final class CreateAnnouncementPriceHistoryAction
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function __invoke(RealEstateAnnouncement|UserCarAnnouncement $announcement, float $price)
    {
        $aph = (new AnnouncementPriceHistory())->setPrice($price);
        
        if ($announcement instanceof RealEstateAnnouncement) {
            $aph->setRealEstateAnnouncement($announcement);
        } else {
            $aph->setUserCarAnnouncement($announcement);
        }

        $this->em->persist($aph);
    }
}
