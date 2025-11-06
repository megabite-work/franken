<?php

namespace App\EventListener;

use App\Entity\Announcement;
use App\Entity\AnnouncementHistory;
use App\Event\AnnouncementChangedEvent;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: AnnouncementChangedEvent::class)]
class AnnouncementChangedEventListener
{
    public function __construct(
        private EntityManagerInterface $em,
        private LoggerInterface $logger,
    ) {}

    public function __invoke(AnnouncementChangedEvent $event): void
    {
        $announcementId = $event->getAnnouncementId();
        $type = $event->getType();
        $this->logger->info("Announcement $announcementId type changed to $type");
        $announcement = $this->em->find(Announcement::class, $announcementId);

        if ($announcement === null) {
            return;
        }
    }

    private function changePrice(Announcement $announcement)
    {
        $data = [
            'price' => $announcement->getPrice(),
            'percentage' => 0,

        ];

        $ah = (new AnnouncementHistory())
            ->setAnnouncement($announcement)
            ->setType(AnnouncementHistory::TYPE_PRICE);

        $this->em->persist($ah);
        $this->em->flush();
    }

    private function changeStatus(Announcement $announcement)
    {
        // Example logic to change the status
    }
}
