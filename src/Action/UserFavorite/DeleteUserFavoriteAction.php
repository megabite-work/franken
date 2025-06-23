<?php

declare(strict_types=1);

namespace App\Action\UserFavorite;

use App\Entity\UserFavorite;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteUserFavoriteAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $userFavorite = $this->em->find(UserFavorite::class, $id);
        $this->em->remove($userFavorite);
        $this->em->flush();
    }
}
