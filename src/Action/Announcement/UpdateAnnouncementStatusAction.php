<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\UpdateAnnouncementStatusDto;
use App\Entity\Announcement;
use App\Entity\Bonus;
use App\Entity\ModerationHistory;
use App\Entity\Staff;
use App\Entity\Tariff;
use App\Entity\UserTransaction;
use App\Enum\ModeratorScope;
use App\Enum\UserDefaultCount;
use App\Event\AnnouncementChangedEvent;
use App\Exception\ErrorException;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class UpdateAnnouncementStatusAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
        private EventDispatcherInterface $dispatcher,
    ) {}

    public function __invoke(int $id, UpdateAnnouncementStatusDto $dto, ?Staff $moderator = null): void
    {
        $announcement = $this->repo->findById($id);
        $user = $announcement->getUser();
        $event = new AnnouncementChangedEvent($announcement->getId());

        if (
            Announcement::STATUS_SENT_TO_MODERATION === $dto->status
            && \in_array($announcement->getStatus(), [Announcement::STATUS_CREATED, Announcement::STATUS_REJECTED, Announcement::STATUS_ACTIVE], true)
        ) {
            if (!empty($user->getBonus()) && !empty($user->getBonus()['post'])) {
                $bonus = $user->getBonus();
                $limit = (int) $bonus['post'] - 1;
                $bonus['post'] = $limit > 0 ? $limit : 0;
                $user->setBonus($bonus);
                // $announcementHistory = AnnouncementHistory::createTopOrPostHistory($announcement, 0, AnnouncementHistory::TYPE_POST, false);
                // $this->em->persist($announcementHistory);
            } else {
                if (empty($dto->tariffIds)) {
                    throw new ErrorException('Announcement', 'Tariff ids is required', 400);
                }
                $tariffs = $this->em->getRepository(Tariff::class)->findBy(['id' => $dto->tariffIds]);
                $totalPrice = \array_reduce($tariffs, fn($carry, Tariff $item) => $carry + $item->getTotalPrice(), 0);

                if ($user->getBalance() < $totalPrice) {
                    throw new ErrorException('Announcement', 'Not enough balance');
                }

                foreach ($tariffs as $tariff) {
                    $userTransaction = UserTransaction::createReserved($user, $tariff, $announcement);
                    // $announcementHistory = AnnouncementHistory::createTopOrPostHistory($announcement, $tariff->getTotalPrice(), $tariff->getType());
                    // $this->em->persist($announcementHistory);
                    $this->em->persist($userTransaction);
                }
            }
            $moderator = $this->getModerator($announcement);
            $this->em->persist(new ModerationHistory($announcement, $moderator));
            $announcement->setSendModerationAt(new \DateTimeImmutable())->setPayedAt(new \DateTimeImmutable());
            $event = new AnnouncementChangedEvent($announcement->getId(), $dto->tariffIds);
        } elseif (Announcement::STATUS_CREATED === $dto->status && Announcement::STATUS_SENT_TO_MODERATION === $announcement->getStatus()) {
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

            // foreach ($announcementHistories as $announcementHistory) {
            //     $announcementHistory->setEndedAt(new \DateTimeImmutable());
            // }

            foreach ($userTransactions as $userTransaction) {
                $userTransaction->updateStatusAndUserBalance(UserTransaction::STATUS_CENCELLED);
            }
            $announcement->setSendModerationAt(null)->setPayedAt(null);
        } elseif (Announcement::STATUS_NOT_ACTIVE === $dto->status && Announcement::STATUS_ACTIVE === $announcement->getStatus()) {
            $announcement->setStoppedAt(new \DateTimeImmutable());
        } elseif (Announcement::STATUS_DELETED === $dto->status) {
            $announcement->setDeletedAt(new \DateTime())->setMessage($dto->message);
        } elseif (Announcement::STATUS_ACTIVE === $dto->status && Announcement::STATUS_NOT_ACTIVE === $announcement->getStatus()) {
            $announcement->setStoppedAt(null);
        } elseif ($moderator && $moderator instanceof Staff) {
            $moderator = $this->em->find(Staff::class, $moderator->getId());
            $mh = $this->em->getRepository(ModerationHistory::class)->findOneBy(['announcement' => $announcement, 'moderator' => $moderator, 'status' => ModerationHistory::STATUS_PENDING], ['id' => 'DESC']);

            if (!$mh) {
                throw new ErrorException('Announcement', 'Moderation history not found');
            }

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

            if (Announcement::STATUS_ACCEPTED === $dto->status && Announcement::STATUS_SENT_TO_MODERATION === $announcement->getStatus()) {
                $announcement->setAcceptedAt(new \DateTimeImmutable());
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
                        $defaultExpiredDays = $this->em->getRepository(Bonus::class)->findOneBy(['key' => UserDefaultCount::DURATION])->getValue();
                        // $announcementHistory->setEndedAt((new \DateTimeImmutable("+{$defaultExpiredDays} day"))->setTime(23, 59, 59));
                        $announcement->setExpiredAt((new \DateTimeImmutable("+{$defaultExpiredDays} day"))->setTime(23, 59, 59));
                    }
                }
                $mh->setStatus(ModerationHistory::STATUS_ACCEPTED);
            } elseif (Announcement::STATUS_REJECTED === $dto->status && Announcement::STATUS_SENT_TO_MODERATION === $announcement->getStatus()) {
                if ($announcement->getPayedAt()) {
                    foreach ($userTransactions as $userTransaction) {
                        $userTransaction->updateStatusAndUserBalance(UserTransaction::STATUS_CENCELLED);
                    }
                } elseif (!empty($user->getBonus()) && isset($user->getBonus()['post'])) {
                    $bonus = $user->getBonus();
                    ++$bonus['post'];
                    $user->setBonus($bonus);
                }
                $mh->setStatus(ModerationHistory::STATUS_REJECTED);
                $announcement->setMessage($dto->message);
            }
            $this->em->persist($mh);
        }

        $announcement->setStatus($dto->status);
        $this->em->flush();
        $this->dispatcher->dispatch($event);
    }

    private function getModerator(Announcement $announcement): Staff
    {
        $type = $announcement->getType();
        $dealType = $announcement->getDealType();
        $scope = "{$type->value}_{$dealType->value}";
        $type = ModeratorScope::from($scope)->type();
        $moderatorRepo = $this->em->getRepository(Staff::class);
        $moderators = $moderatorRepo->findByType($type);

        $moderatorWithLeast = null;
        $minAnnouncements = PHP_INT_MAX;

        foreach ($moderators as $moderator) {
            $appCount = $this->repo->countByModerator($moderator->getId());
            if ($appCount < $minAnnouncements) {
                $minAnnouncements = $appCount;
                $moderatorWithLeast = $moderator;
            }
        }

        if ($moderatorWithLeast !== null) {
            return $moderatorWithLeast;
        } else {
            throw new ErrorException("Announcement", "No moderator found for this category.", 500);
        }
    }
}
