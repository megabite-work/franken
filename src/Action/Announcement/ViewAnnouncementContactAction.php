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

        $tariffName = null;
        if ($user instanceof User) {
            $tariffName = $this->contactByUser($user, $announcement, $fromBalance);
        } else {
            $tariffName = $this->contactByDeviceToken($user);
        }

        AnnouncementAccess::checkExistsAndCreate($user, $announcement, $tariffName);
        $this->em->flush();
    }

    public function contactByUser(User $user, Announcement $announcement, ?bool $fromBalance = false): ?string
    {
        $tariffName = null;
        if (!empty($user->getBonus()) && !empty($user->getBonus()['view'])) {
            $bonus = $user->getBonus();
            $limit = (int) $bonus['view'] - 1;
            $bonus['view'] = $limit > 0 ? $limit : 0;
            $user->setBonus($bonus);
            $tariffName = 'Bonus';
        } elseif ($fromBalance) {
            $tariff = $this->em
                ->getRepository(Tariff::class)
                ->findOneBy(['type' => Tariff::TYPE_VIEW]);

            if ($user->getBalance() < $tariff->getTotalPrice()) {
                throw new ErrorException('Announcement', 'Not enough balance');
            }

            $userTransaction = UserTransaction::createOutput($user, $tariff, $announcement);
            $tariffName = 'Paketsiz';
            
            $this->em->persist($userTransaction);
        } else {
            $tariffName = ($this->checkUserTariffUsedAndDecrement)($user);
        }

        return $tariffName;
    }

    public function contactByDeviceToken(string $deviceToken): ?string
    {
        $tariffName = null;
        /** @var UserDevice $deviceTokenEntity */
        $deviceTokenEntity = $this->em->getRepository(UserDevice::class)->findOneBy(['deviceToken' => $deviceToken]);
        if (!empty($deviceTokenEntity->getBonus()) && $deviceTokenEntity->getBonus() > 0) {
            $deviceTokenEntity->setBonus($deviceTokenEntity->getBonus() - 1);
            $tariffName = 'Bonus';
        } else {
            throw new ErrorException('Announcement', 'Not enough bonus');
        }

        return $tariffName;
    }
}
