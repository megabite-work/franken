<?php

declare(strict_types=1);

namespace App\Action\ServiceRequest;

use App\Dto\ServiceRequest\ServiceRequestItemUpdateDto;
use App\Entity\AbstractUser;
use App\Entity\User;
use App\Enum\UserRole;
use App\Repository\ServiceRequestItemRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateServiceRequestItemAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private ServiceRequestItemRepository $repo,
    ) {
    }

    public function __invoke(int $id, ServiceRequestItemUpdateDto $dto, AbstractUser $user): void
    {
        $item = $this->repo->findById($id);
        $item->setStatus($dto->status)
            ->setPrice($dto->price)
            ->setMessage($dto->message);
        UserRole::PARTNER === $user->getRole()
            ? $item->getServiceRequest()->setModerator($user)
            : $item->setPartner($user);

        $this->em->flush();
    }
}
