<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Action\UserAnnouncementAccess\CreateUserAnnouncementAccessAction;
use App\Action\UserService\CreateAndPersistUserServiceAction;
use App\Action\UserTariff\CheckUserTariffUsedAndDecrement;
use App\Action\UserTransaction\CreateAndPersistUserTransactionAction;
use App\Entity\RealEstateAnnouncement;
use App\Entity\Service;
use App\Entity\User;
use App\Entity\UserAnnouncementAccess;
use App\Entity\UserDevice;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use Doctrine\ORM\EntityManagerInterface;

final class ViewContactRealEstateAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private CheckUserTariffUsedAndDecrement $checkUserTariffUsedAndDecrement,
        private CreateUserAnnouncementAccessAction $createUserAnnouncementAccessAction,
        private CreateAndPersistUserTransactionAction $createAndPersistUserTransactionAction,
        private CreateAndPersistUserServiceAction $createAndPersistUserServiceAction,
    ) {}

    public function contact(int $id, User $user, ?bool $fromBalance = false): void
    {
        if (!empty($user->getBonus()) && !empty($user->getBonus()['view'])) {
            $bonus = $user->getBonus();
            $limit = (int) $bonus['view'] - 1;
            $bonus['view'] = $limit > 0 ? $limit : 0;
            $user->setBonus($bonus);
        } elseif ($fromBalance) {
            $service = $this->em
                ->getRepository(Service::class)
                ->findOneBy(['key' => RealEstateAnnouncement::VIEW_CONTACT_SERVICE_KEY]);

            if ($user->getBalance() < $service->getPrice()) {
                throw new ErrorException('Announcement', 'Not enough balance');
            }

            $user->setBalance($user->getBalance() - $service->getPrice());
            $this->createAndPersistUserTransactionAction->createAndPersistForAnnouncement(
                $user,
                $service->getPrice(),
                UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT,
                $service->getId(),
                UserTransaction::STATUS_SUCCESS
            );
            ($this->createAndPersistUserServiceAction)($user, $service);
        } else {
            ($this->checkUserTariffUsedAndDecrement)($user);
        }
        ($this->createUserAnnouncementAccessAction)($user, $id, UserAnnouncementAccess::TYPE_REAL_ESTATE);
        $this->em->flush();
    }

    public function contactByDeviceToken(int $id, string $deviceToken): void
    {
        $deviceTokenEntity = $this->em->getRepository(UserDevice::class)->findOneBy(['deviceToken' => $deviceToken]);
        if (!empty($deviceTokenEntity->getBonus()) && $deviceTokenEntity->getBonus() > 0) {
            $deviceTokenEntity->setBonus($deviceTokenEntity->getBonus() - 1);
            ($this->createUserAnnouncementAccessAction)($deviceToken, $id, UserAnnouncementAccess::TYPE_REAL_ESTATE);
            $this->em->flush();
        } else {
            throw new ErrorException('Announcement', 'Not enough bonus');
        }
    }
}
