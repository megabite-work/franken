<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Action\UserTariff\CheckUserTariffUsedAndDecrement;
use App\Entity\Announcement;
use App\Entity\AnnouncementAccess;
use App\Entity\Tariff;
use App\Entity\User;
use App\Entity\UserDevice;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use Doctrine\ORM\EntityManagerInterface;

final class ViewAnnouncementContactAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private CheckUserTariffUsedAndDecrement $checkUserTariffUsedAndDecrement,
    ) {
    }

    public function __invoke(int $id, User|string $user, ?bool $fromBalance = false): void
    {
        $repo = $this->em->getRepository(Announcement::class);
        $announcement = $repo->findByIdWithAccesses($id);

        if ($user instanceof User) {
            $this->contactByUser($user, $announcement, $fromBalance);
        } else {
            $this->contactByDeviceToken($user);
        }

        AnnouncementAccess::checkExistsAndCreate($user, $announcement);
        $this->em->flush();
    }

    public function contactByUser(User $user, Announcement $announcement, ?bool $fromBalance = false): void
    {
        if (!empty($user->getBonus()) && !empty($user->getBonus()['view'])) {
            $bonus = $user->getBonus();
            $limit = (int) $bonus['view'] - 1;
            $bonus['view'] = $limit > 0 ? $limit : 0;
            $user->setBonus($bonus);
        } elseif ($fromBalance) {
            $tariff = $this->em
                ->getRepository(Tariff::class)
                ->findOneBy(['type' => Tariff::TYPE_VIEW]);

            if ($user->getBalance() < $tariff->getTotalPrice()) {
                throw new ErrorException('Announcement', 'Not enough balance');
            }

            $userTransaction = UserTransaction::createOutput($user, $tariff, $announcement);
            $this->em->persist($userTransaction);
        } else {
            ($this->checkUserTariffUsedAndDecrement)($user);
        }
    }

    public function contactByDeviceToken(string $deviceToken): void
    {
        /** @var UserDevice $deviceTokenEntity */
        $deviceTokenEntity = $this->em->getRepository(UserDevice::class)->findOneBy(['deviceToken' => $deviceToken]);
        if (!empty($deviceTokenEntity->getBonus()) && $deviceTokenEntity->getBonus() > 0) {
            $deviceTokenEntity->setBonus($deviceTokenEntity->getBonus() - 1);
        } else {
            throw new ErrorException('Announcement', 'Not enough bonus');
        }
    }
}
