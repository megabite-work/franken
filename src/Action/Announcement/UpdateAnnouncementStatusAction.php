<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\UpdateAnnouncementStatusDto;
use App\Entity\Announcement;
use App\Entity\AnnouncementHistory;
use App\Entity\Tariff;
use App\Entity\User;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateAnnouncementStatusAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, UpdateAnnouncementStatusDto $dto, ?User $moderator = null): void
    {
        $announcement = $this->repo->findById($id);
        $user = $announcement->getUser();

        if (
            $dto->status === Announcement::STATUS_SENT_TO_MODERATION &&
            \in_array($announcement->getStatus(), [Announcement::STATUS_CREATED, Announcement::STATUS_REJECTED, Announcement::STATUS_ACTIVE], true)
        ) {
            if (!empty($user->getBonus()) && !empty($user->getBonus()['post'])) {
                $bonus = $user->getBonus();
                $limit = (int) $bonus['post'] - 1;
                $bonus['post'] = $limit > 0 ? $limit : 0;
                $user->setBonus($bonus);
                $announcementHistory = AnnouncementHistory::createTopOrPostHistory($announcement, 0, AnnouncementHistory::TYPE_POST, false);
                $this->em->persist($announcementHistory);
            } else {
                $tariffs = $this->em->getRepository(Tariff::class)->findBy(['id' => $dto->tariffIds]);
                $totalPrice = \array_reduce($tariffs, fn(int $carry, Tariff $item) => $carry + $item->getTotalPrice(), 0);

                if ($user->getBalance() < $totalPrice) {
                    throw new ErrorException('Announcement', 'Not enough balance');
                }

                foreach ($tariffs as $tariff) {
                    $userTransaction = UserTransaction::createReserved($user, $tariff, $announcement);
                    $announcementHistory = AnnouncementHistory::createTopOrPostHistory($announcement, $tariff->getTotalPrice(), $tariff->getType());
                    $this->em->persist($announcementHistory);
                    $this->em->persist($userTransaction);
                }

                $announcement->setPayedAt(new \DateTimeImmutable());
            }
            $announcement->setSendModerationAt(new \DateTimeImmutable())->setPayedAt(new \DateTimeImmutable());
        } elseif ($dto->status === Announcement::STATUS_CREATED && $announcement->getStatus() === Announcement::STATUS_SENT_TO_MODERATION) {
            $userTransactions = $this->em
                ->getRepository(UserTransaction::class)
                ->findBy([
                    'type' => UserTransaction::RESERVED,
                    'announcement' => $announcement,
                    'user' => $user,
                    'status' => UserTransaction::STATUS_PENDING,
                ]);
            $announcementHistories = $this->em
                ->getRepository(AnnouncementHistory::class)
                ->findBy([
                    'announcement' => $announcement,
                    'endedAt' => null,
                ]);

            foreach ($announcementHistories as $announcementHistory) {
                $announcementHistory->setEndedAt(new \DateTimeImmutable());
            }

            foreach ($userTransactions as $userTransaction) {
                $userTransaction->updateStatusAndUserBalance(UserTransaction::STATUS_CENCELLED);
            }
            $announcement->setSendModerationAt(null)->setPayedAt(null);
        } elseif ($dto->status === Announcement::STATUS_NOT_ACTIVE && $announcement->getStatus() === Announcement::STATUS_ACTIVE) {
            $announcement->setStoppedAt(new \DateTimeImmutable());
        } elseif ($dto->status === Announcement::STATUS_DELETED) {
            $announcement->setDeletedAt(new \DateTime());
        } elseif ($dto->status === Announcement::STATUS_ACTIVE && $announcement->getStatus() === Announcement::STATUS_NOT_ACTIVE) {
            $announcement->setStoppedAt(null);
        } elseif ($moderator) {
            $userTransactions = $this->em
                ->getRepository(UserTransaction::class)
                ->findBy([
                    'type' => UserTransaction::RESERVED,
                    'announcement' => $announcement,
                    'user' => $user,
                    'status' => UserTransaction::STATUS_PENDING,
                ]);
            $announcementHistories = $this->em
                ->getRepository(AnnouncementHistory::class)
                ->findBy([
                    'announcement' => $announcement,
                    'endedAt' => null,
                ]);
            $announcement->setMessage($dto->message)->setModerator($moderator);

            if ($dto->status === Announcement::STATUS_ACCEPTED && $announcement->getStatus() === Announcement::STATUS_SENT_TO_MODERATION) {
                $announcement->setAcceptedAt(new \DateTimeImmutable());
                if ($announcement->getPayedAt()) {
                    foreach ($userTransactions as $userTransaction) {
                        $expiredDay = $userTransaction->getTariff()->getLimit();
                        if ($userTransaction->getTariff()->getType() === Tariff::TYPE_POST) {
                            $announcement->setExpiredAt((new \DateTimeImmutable("+{$expiredDay} day"))->setTime(23, 59, 59));
                        } else if ($userTransaction->getTariff()->getType() === Tariff::TYPE_TOP) {
                            $announcement->setTopExpiredAt((new \DateTimeImmutable("+{$expiredDay} day"))->setTime(23, 59, 59));
                        }
                        $userTransaction->updateStatusAndUserBalance(UserTransaction::STATUS_SUCCESS);

                        foreach ($announcementHistories as $announcementHistory) {
                            if ($userTransaction->getTariff()->getType() ===  $announcementHistory->getType()) {
                                $announcementHistory->setEndedAt((new \DateTimeImmutable("+{$expiredDay} day"))->setTime(23, 59, 59));
                            }
                        }
                    }

                    if (empty($userTransactions)) {
                        $announcementHistory = $this->em
                            ->getRepository(AnnouncementHistory::class)
                            ->findOneBy([
                                'announcement' => $announcement,
                                'endedAt' => null,
                                'price' => 0
                            ]);
                        $defaultExpiredDays = Announcement::DEFAULT_EXPIRED_DAYS;
                        $announcementHistory->setEndedAt((new \DateTimeImmutable("+{$defaultExpiredDays} day"))->setTime(23, 59, 59));
                        $announcement->setExpiredAt((new \DateTimeImmutable("+{$defaultExpiredDays} day"))->setTime(23, 59, 59));
                    }
                }
            } elseif ($dto->status === Announcement::STATUS_REJECTED && $announcement->getStatus() === Announcement::STATUS_SENT_TO_MODERATION) {
                if ($announcement->getPayedAt()) {
                    foreach ($userTransactions as $userTransaction) {
                        $userTransaction->updateStatusAndUserBalance(UserTransaction::STATUS_CENCELLED);
                    }
                } elseif (!empty($user->getBonus()) && isset($user->getBonus()['post'])) {
                    $bonus = $user->getBonus();
                    $bonus['post'] += 1;
                    $user->setBonus($bonus);
                }
            }
        }

        $announcement->setStatus($dto->status);
    }
}
