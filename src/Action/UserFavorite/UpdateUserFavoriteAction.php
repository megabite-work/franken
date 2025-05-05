<?php

declare(strict_types=1);

namespace App\Action\UserFavorite;

use App\Dto\UserFavorite\UserFavoriteRequestDto;
use App\Entity\UserFavorite;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateUserFavoriteAction
{
    public function __construct(
        private EntityManagerInterface $em,

    ) {}

    public function __invoke(int $id, UserFavoriteRequestDto $dto): void
    {
        $userFavorite = $this->em->find(UserFavorite::class, $id);
        $userFavorite->setTitle($dto->title)
            ->setFilter($dto->filter?->toArray())
            ->setType($dto->type)
            ->setAnnouncementId($dto->announcementId)
            ->setIsActive($dto->isActive);
        $this->em->flush();
    }
}
