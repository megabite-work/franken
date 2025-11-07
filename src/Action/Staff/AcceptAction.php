<?php

declare(strict_types=1);

namespace App\Action\Staff;

use App\Dto\Staff\AcceptRequestDto;
use App\Entity\Announcement;
use App\Entity\Bonus;
use App\Entity\ModerationHistory;
use App\Entity\Partner;
use App\Entity\ServiceRequestItem;
use App\Entity\Staff;
use App\Entity\Tariff;
use App\Entity\UserTransaction;
use App\Enum\ModeratorType;
use App\Enum\UserDefaultCount;
use App\Event\AnnouncementChangedEvent;
use App\Repository\AnnouncementRepository;
use App\Repository\ServiceRequestItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class AcceptAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $announcementRepository,
        private ServiceRequestItemRepository $serviceRequestItemRepository,
        private EventDispatcherInterface $dispatcher,
    ) {}

    public function __invoke(AcceptRequestDto $dto, Staff $moderator): void
    {
        match (ModeratorType::from($dto->moderatorType)) {
            ModeratorType::ANNOUNCEMENT => $this->acceptAnnouncement($dto, $moderator),
            ModeratorType::SERVICE => $this->acceptServiceRequestItem($dto),
            default => null,
        };
    }

    private function acceptAnnouncement(AcceptRequestDto $dto, Staff $moderator)
    {
        $announcement = $this->announcementRepository->findById($dto->id);
        $user = $announcement->getUser();

        $userTransactions = $this->em
            ->getRepository(UserTransaction::class)
            ->findBy([
                'type' => UserTransaction::RESERVED,
                'announcement' => $announcement,
                'user' => $user,
                'status' => UserTransaction::STATUS_PENDING,
            ]);
        // $announcementHistories = $this->em
        //     ->getRepository(AnnouncementHistory::class)
        //     ->findBy([
        //         'announcement' => $announcement,
        //         'endedAt' => null,
        //     ]);

        if (Announcement::STATUS_SENT_TO_MODERATION === $announcement->getStatus()) {
            $mhRepo = $this->em->getRepository(ModerationHistory::class);
            $mh = $mhRepo->findLastPendingByModeratorAndAnnouncement($announcement, $moderator);
            $announcement->setAcceptedAt(new \DateTimeImmutable())
                ->setStatus(Announcement::STATUS_ACCEPTED);
            $mh->setFinishedAt(new \DateTimeImmutable())->setStatus(ModerationHistory::STATUS_ACCEPTED);

            if ($announcement->getPayedAt()) {
                foreach ($userTransactions as $userTransaction) {
                    $expiredDay = $userTransaction->getTariff()->getLimit();
                    if (Tariff::TYPE_POST === $userTransaction->getTariff()->getType()) {
                        $announcement->setExpiredAt((new \DateTimeImmutable("+{$expiredDay} day"))->setTime(23, 59, 59));
                    } elseif (Tariff::TYPE_TOP === $userTransaction->getTariff()->getType()) {
                        $announcement->setTopExpiredAt((new \DateTimeImmutable("+{$expiredDay} day"))->setTime(23, 59, 59));
                    }
                    $userTransaction->updateStatusAndUserBalance(UserTransaction::STATUS_SUCCESS);

                    // foreach ($announcementHistories as $announcementHistory) {
                    //     if ($userTransaction->getTariff()->getType() === $announcementHistory->getType()) {
                    //         $announcementHistory->setEndedAt((new \DateTimeImmutable("+{$expiredDay} day"))->setTime(23, 59, 59));
                    //     }
                    // }
                }

                if (empty($userTransactions)) {
                    // $announcementHistory = $this->em
                    //     ->getRepository(AnnouncementHistory::class)
                    //     ->findOneBy([
                    //         'announcement' => $announcement,
                    //         'endedAt' => null,
                    //         'price' => 0,
                    //     ]);
                    $defaultExpiredDays = $this->em->getRepository(Bonus::class)->findOneBy(['key' => UserDefaultCount::DURATION->value])->getValue();
                    // $announcementHistory->setEndedAt((new \DateTimeImmutable("+{$defaultExpiredDays} day"))->setTime(23, 59, 59));
                    $announcement->setExpiredAt((new \DateTimeImmutable("+{$defaultExpiredDays} day"))->setTime(23, 59, 59));
                }
            }

            $this->em->flush();
            $this->dispatcher->dispatch(new AnnouncementChangedEvent($announcement->getId()));
        }
    }

    private function acceptServiceRequestItem(AcceptRequestDto $dto)
    {
        $entity = $this->serviceRequestItemRepository->find($dto->id);
        $entity->setStatus(ServiceRequestItem::STATUS_ACCEPTED)
            ->setPartner($this->em->getReference(Partner::class, $dto->partnerId))
            ->setPrice($dto->price)
            ->setCommission($dto->commission);

        $this->em->flush();
    }
}
