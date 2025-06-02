<?php

declare(strict_types=1);

namespace App\Action\RealEstateAnnouncement;

use App\Action\UserService\CreateAndPersistUserServiceAction;
use App\Action\UserTransaction\CreateAndPersistUserTransactionAction;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementUpdateStatusDto;
use App\Entity\RealEstateAnnouncement;
use App\Entity\Tariff;
use App\Entity\User;
use App\Entity\UserTransaction;
use App\Exception\ErrorException;
use App\Repository\RealEstateAnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateStatusRealEstateAnnouncementAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private RealEstateAnnouncementRepository $repo,
        private CreateAndPersistUserServiceAction $createAndPersistUserServiceAction,
        private CreateAndPersistUserTransactionAction $createAndPersistUserTransactionAction,
    ) {}

    public function __invoke(int $id, RealEstateAnnouncementUpdateStatusDto $dto, ?User $operator = null): void
    {
        $realEstateAnnouncement = $this->repo->findById($id);
        $user = $realEstateAnnouncement->getUser();
        $service = $realEstateAnnouncement->getService();

        if (
            $dto->status === RealEstateAnnouncement::STATUS_SENT_TO_MODERATION &&
            \in_array($realEstateAnnouncement->getStatus(), [RealEstateAnnouncement::STATUS_CREATED, RealEstateAnnouncement::STATUS_REJECTED], true)
        ) {
            if (!empty($user->getBonus()) && !empty($user->getBonus()['post'])) {
                $bonus = $user->getBonus();
                $limit = (int) $bonus['post'] - 1;
                $bonus['post'] = $limit > 0 ? $limit : 0;
                $user->setBonus($bonus);
            } else {
                $postPrice = 0;
                $topPrice = count($dto->tariffIds) > 1 ? 0 : null;
                $tariffs = $this->em->getRepository(Tariff::class)->findBy(['id' => $dto->tariffIds]);

                foreach ($tariffs as $tariff) {
                    if ($tariff->getType() === Tariff::TYPE_POST) {
                        $postPrice = $tariff->getPrice();
                    } else if ($tariff->getType() === Tariff::TYPE_TOP) {
                        $topPrice = $tariff->getPrice();
                    }
                }

                if ($user->getBalance() < ($postPrice + $topPrice)) {
                    throw new ErrorException('Announcement', 'Not enough balance');
                }

                $user->setBalance($user->getBalance() - ($postPrice + $topPrice));
                $this->createAndPersistUserTransactionAction->createAndPersist(
                    $user,
                    UserTransaction::RESERVED,
                    $postPrice,
                    UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT,
                    $realEstateAnnouncement->getId(),
                );
                if ($topPrice !== null && $topPrice > 0) {
                    $this->createAndPersistUserTransactionAction->createAndPersist(
                        $user,
                        UserTransaction::RESERVED,
                        $topPrice,
                        UserTransaction::FOR_TOP,
                        $realEstateAnnouncement->getId(),
                    );
                }
                $realEstateAnnouncement->setPayedAt(new \DateTimeImmutable());
            }
            $realEstateAnnouncement->setSendModerationAt(new \DateTimeImmutable())->setPayedAt(new \DateTimeImmutable());
        } elseif ($dto->status === RealEstateAnnouncement::STATUS_CREATED && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_SENT_TO_MODERATION) {
            $userTransaction = $this->em
                ->getRepository(UserTransaction::class)
                ->findOneBy([
                    'type' => UserTransaction::RESERVED,
                    'source' => $realEstateAnnouncement->getId(),
                    'user' => $user,
                    'why' => UserTransaction::FOR_REAL_ESTATE_ANNOUNCEMENT,
                ]);
            $userTransactionTop = $this->em
                ->getRepository(UserTransaction::class)
                ->findOneBy([
                    'type' => UserTransaction::RESERVED,
                    'source' => $realEstateAnnouncement->getId(),
                    'user' => $user,
                    'why' => UserTransaction::FOR_TOP,
                ]);
            $realEstateAnnouncement->setSendModerationAt(null)->setPayedAt(null);
            $userTransaction->setStatus(UserTransaction::STATUS_CENCELLED);
            $user->setBalance($user->getBalance() + $userTransaction->getAmount());
        } elseif ($dto->status === RealEstateAnnouncement::STATUS_NOT_ACTIVE && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_ACTIVE) {
            $realEstateAnnouncement->setStoppedAt(new \DateTimeImmutable());
        } elseif ($dto->status === RealEstateAnnouncement::STATUS_DELETED) {
            $realEstateAnnouncement->setDeletedAt(new \DateTime());
        } elseif ($dto->status === RealEstateAnnouncement::STATUS_ACTIVE && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_NOT_ACTIVE) {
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

            if ($dto->status === RealEstateAnnouncement::STATUS_ACCEPTED && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_SENT_TO_MODERATION) {
                $realEstateAnnouncement->setAcceptedAt(new \DateTimeImmutable());
                if ($realEstateAnnouncement->getPayedAt()) {
                    $userTransaction->setStatus(UserTransaction::STATUS_SUCCESS)->setType(UserTransaction::OUTPUT);
                    ($this->createAndPersistUserServiceAction)($user, $service);
                }
            } elseif ($dto->status === RealEstateAnnouncement::STATUS_REJECTED && $realEstateAnnouncement->getStatus() === RealEstateAnnouncement::STATUS_SENT_TO_MODERATION) {
                if ($realEstateAnnouncement->getPayedAt()) {
                    $userTransaction->setStatus(UserTransaction::STATUS_CENCELLED)->setType(UserTransaction::RESERVED);
                    $user->setBalance($user->getBalance() + $userTransaction->getAmount());
                } elseif (!empty($user->getBonus()) && isset($user->getBonus()['post'])) {
                    $bonus = $user->getBonus();
                    $bonus['post'] += 1;
                    $user->setBonus($bonus);
                }
            }
        }

        $realEstateAnnouncement->setStatus($dto->status);
    }
}
