<?php

namespace App\EventListener;

use App\Entity\Announcement;
use App\Entity\AnnouncementHistory;
use App\Entity\Bonus;
use App\Entity\Tariff;
use App\Enum\UserDefaultCount;
use App\Event\AnnouncementChangedEvent;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: AnnouncementChangedEvent::class)]
class AnnouncementChangedEventListener
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
        private LoggerInterface $logger,
    ) {}

    public function __invoke(AnnouncementChangedEvent $event): void
    {
        $announcementId = $event->getAnnouncementId();
        $tariffIds = $event->getTariffIds();
        $announcement = $this->repo->findByIdWithHistoryAndModerations($announcementId);
        $ah = (new AnnouncementHistory())
            ->setAnnouncement($announcement)
            ->setType(AnnouncementHistory::TYPE_STATUS);

        $status = $announcement->getStatus();
        $data = [
            'status' => $status,
            'status_name' => $announcement->getStatusName(),
            'price' => 0,
        ];


        if ($status === Announcement::STATUS_ACCEPTED) {
            $oldAh = $announcement
                ->getHistoriesOrderByDesc()
                ->findFirst(
                    fn(AnnouncementHistory $ah) => $ah->getType() === AnnouncementHistory::TYPE_STATUS && $ah->getData()['status'] == Announcement::STATUS_SENT_TO_MODERATION
                );

            if ($oldAh) {
                $oldData = $oldAh->getData();
                if (!empty($oldData['post'])) {
                    $data['post']['ended_at'] = date('Y-m-d H:i', strtotime('+ ' . $oldData['post']['limit'] . ' days'));
                }
                if (!empty($oldData['top'])) {
                    $data['top']['ended_at'] = date('Y-m-d H:i', strtotime('+ ' . $oldData['top']['limit'] . ' days'));
                }
                $data['is_reserved'] = false;
            }
        } else if ($status === Announcement::STATUS_ACTIVE) {
            $oldAh = $announcement
                ->getHistoriesOrderByDesc()
                ->findFirst(
                    fn(AnnouncementHistory $ah) => $ah->getType() === AnnouncementHistory::TYPE_STATUS && $ah->getData()['status'] === Announcement::STATUS_ACCEPTED
                );
            $data['status_name'] = "Aktiv";

            if ($oldAh && !empty($oldAh->getData()['top'])) {
                $data['status_name'] .= " + TOP";
            }
        } else if ($status === Announcement::STATUS_SENT_TO_MODERATION) {
            $user = $announcement->getUser();
            if (!empty($user->getBonus()) && !empty($user->getBonus()['post'])) {
                $defaultExpiredDays = $this->em->getRepository(Bonus::class)->findOneBy(['key' => UserDefaultCount::DURATION])->getValue();
                $data['post']['limit'] = $defaultExpiredDays;
                $data['post']['price'] = 0;
                $data['is_reserved'] = false;
            }
            
            $tariffs = $tariffIds ? $this->em->getRepository(Tariff::class)->findBy(['id' => $tariffIds]) : [];
            foreach ($tariffs as $tariff) {
                $data[$tariff->getType()]['limit'] = $tariff->getLimit();
                $data[$tariff->getType()]['price'] = $tariff->getTotalPrice();
                $data['is_reserved'] = true;
                $data['price'] += $tariff->getTotalPrice();
            }
        }

        $ah->setData($data);
        $this->em->flush();
    }
}
