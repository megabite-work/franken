<?php

declare(strict_types=1);

namespace App\Action\User;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteUserAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $user = $this->em->find(User::class, $id);
        $user->setDeletedAt(new \DateTime());
        $this->em->flush();
    }
}
