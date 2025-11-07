<?php

declare(strict_types=1);

namespace App\Action\Staff;

use App\Dto\Staff\RejectRequestDto;
use App\Entity\Announcement;
use App\Entity\ModerationHistory;
use App\Entity\ServiceRequestItem;
use App\Entity\Staff;
use App\Entity\UserTransaction;
use App\Enum\ModeratorType;
use App\Event\AnnouncementChangedEvent;
use App\Repository\AnnouncementRepository;
use App\Repository\ServiceRequestItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class RejectAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $announcementRepository,
        private ServiceRequestItemRepository $serviceRequestItemRepository,
        private EventDispatcherInterface $dispatcher,
    ) {}

    public function __invoke(RejectRequestDto $dto, Staff $moderator): void
    {
        match (ModeratorType::from($dto->moderatorType)) {
            ModeratorType::ANNOUNCEMENT => $this->rejectAnnouncement($dto, $moderator),
            ModeratorType::SERVICE => $this->rejectServiceRequestItem($dto),
            default => null,
        };
    }

    private function rejectAnnouncement(RejectRequestDto $dto, Staff $moderator)
    {
        $announcement = $this->announcementRepository->findById($dto->id);
        $announcement->setStatus(Announcement::STATUS_REJECTED)->setMessage($dto->message);
        $user = $announcement->getUser();

        $userTransactions = $this->em
            ->getRepository(UserTransaction::class)
            ->findBy([
                'type' => UserTransaction::RESERVED,
                'announcement' => $announcement,
                'user' => $user,
                'status' => UserTransaction::STATUS_PENDING,
            ]);

        $moderator = $this->em->getRepository(Staff::class)->find($moderator->getId());
        $this->em->persist(new ModerationHistory($announcement, $moderator));

        if (Announcement::STATUS_SENT_TO_MODERATION === $announcement->getStatus()) {
            if ($announcement->getPayedAt()) {
                foreach ($userTransactions as $userTransaction) {
                    $userTransaction->updateStatusAndUserBalance(UserTransaction::STATUS_CENCELLED);
                }
            } elseif (!empty($user->getBonus()) && isset($user->getBonus()['post'])) {
                $bonus = $user->getBonus();
                ++$bonus['post'];
                $user->setBonus($bonus);
            }
        }

        $this->em->flush();
        $this->dispatcher->dispatch(new AnnouncementChangedEvent($announcement->getId()));
    }

    private function rejectServiceRequestItem(RejectRequestDto $dto)
    {
        $entity = $this->serviceRequestItemRepository->find($dto->id);
        $entity->setStatus(ServiceRequestItem::STATUS_REJECTED)
            ->setMessage($dto->message);
        $this->em->flush();
    }
}
