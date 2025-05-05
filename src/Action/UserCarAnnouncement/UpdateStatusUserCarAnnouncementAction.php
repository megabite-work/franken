<?php

declare(strict_types=1);

namespace App\Action\UserCarAnnouncement;

use App\Action\UserService\CreateAndPersistUserServiceAction;
use App\Action\UserTransaction\CreateAndPersistUserTransactionAction;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementUpdateStatusDto;
use App\Entity\User;
use App\Entity\UserCarAnnouncement;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use App\Repository\UserCarAnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateStatusUserCarAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserCarAnnouncementRepository $repo,
        private CreateAndPersistUserServiceAction $createAndPersistUserServiceAction,
        private CreateAndPersistUserTransactionAction $createAndPersistUserTransactionAction,

    ) {}

    public function __invoke(int $id, UserCarAnnouncementUpdateStatusDto $dto, ?User $operator = null): void
    {
        $realEstateAnnouncement = $this->repo->findById($id);
        $user = $realEstateAnnouncement->getUser();
        $service = $realEstateAnnouncement->getService();

        if (
            $dto->status === UserCarAnnouncement::STATUS_SENT_TO_MODERATION &&
            \in_array($realEstateAnnouncement->getStatus(), [UserCarAnnouncement::STATUS_CREATED, UserCarAnnouncement::STATUS_REJECTED], true)
        ) {
            if (!empty($user->getBonus()) && !empty($user->getBonus()['announcement'])) {
                $bonus = $user->getBonus();
                $limit = (int) $bonus['announcement'] - 1;
                $bonus['announcement'] = $limit > 0 ? $limit : 0;
                $user->setBonus($bonus);
            } else {
                if ($user->getBalance() < $service->getPrice()) {
                    throw new ErrorException('Announcement', 'Not enough balance');
                }

                $user->setBalance($user->getBalance() - $service->getPrice());
                $this->createAndPersistUserTransactionAction->createAndPersist(
                    $user,
                    UserTransaction::RESERVED,
                    $service->getPrice(),
                    UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT,
                    $realEstateAnnouncement->getId(),
                );
                $realEstateAnnouncement->setPayedAt(new \DateTimeImmutable());
            }
            $realEstateAnnouncement->setSendModerationAt(new \DateTimeImmutable())->setPayedAt(new \DateTimeImmutable());
        } elseif ($dto->status === UserCarAnnouncement::STATUS_CREATED && $realEstateAnnouncement->getStatus() === UserCarAnnouncement::STATUS_SENT_TO_MODERATION) {
            $userTransaction = $this->em
                ->getRepository(UserTransaction::class)
                ->findOneBy([
                    'type' => UserTransaction::RESERVED,
                    'source' => $realEstateAnnouncement->getId(),
                    'user' => $user,
                    'why' => UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT,
                ]);
            $realEstateAnnouncement->setSendModerationAt(null)->setPayedAt(null);
            $userTransaction->setStatus(UserTransaction::STATUS_CENCELLED);
            $user->setBalance($user->getBalance() + $userTransaction->getAmount());
        } elseif ($dto->status === UserCarAnnouncement::STATUS_NOT_ACTIVE && $realEstateAnnouncement->getStatus() === UserCarAnnouncement::STATUS_ACTIVE) {
            $realEstateAnnouncement->setStoppedAt(new \DateTimeImmutable());
        } elseif ($dto->status === UserCarAnnouncement::STATUS_DELETED) {
            $realEstateAnnouncement->setDeletedAt(new \DateTime());
        } elseif ($dto->status === UserCarAnnouncement::STATUS_ACTIVE && $realEstateAnnouncement->getStatus() === UserCarAnnouncement::STATUS_NOT_ACTIVE) {
            $realEstateAnnouncement->setStoppedAt(null);
        } elseif ($operator) {
            $userTransaction = $this->em
                ->getRepository(UserTransaction::class)
                ->findOneBy([
                    'type' => UserTransaction::RESERVED,
                    'source' => $realEstateAnnouncement->getId(),
                    'user' => $user,
                    'why' => UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT,
                ]);
            $realEstateAnnouncement->setMessage($dto->message)->setOperator($user);

            if ($dto->status === UserCarAnnouncement::STATUS_ACCEPTED && $realEstateAnnouncement->getStatus() === UserCarAnnouncement::STATUS_SENT_TO_MODERATION) {
                $realEstateAnnouncement->setAcceptedAt(new \DateTimeImmutable());
                if ($realEstateAnnouncement->getPayedAt()) {
                    $userTransaction->setStatus(UserTransaction::STATUS_SUCCESS)->setType(UserTransaction::OUTPUT);
                    ($this->createAndPersistUserServiceAction)($user, $service);
                }
            } elseif ($dto->status === UserCarAnnouncement::STATUS_REJECTED && $realEstateAnnouncement->getStatus() === UserCarAnnouncement::STATUS_SENT_TO_MODERATION) {
                if ($realEstateAnnouncement->getPayedAt()) {
                    $userTransaction->setStatus(UserTransaction::STATUS_CENCELLED)->setType(UserTransaction::RESERVED);
                    $user->setBalance($user->getBalance() + $userTransaction->getAmount());
                } elseif (!empty($user->getBonus()) && isset($user->getBonus()['announcement'])) {
                    $bonus = $user->getBonus();
                    $bonus['announcement'] += 1;
                    $user->setBonus($bonus);
                }
            }
        }

        $realEstateAnnouncement->setStatus($dto->status);
    }
}
