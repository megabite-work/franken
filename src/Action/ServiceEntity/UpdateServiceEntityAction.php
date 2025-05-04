<?php

declare(strict_types=1);

namespace App\Action\ServiceEntity;

use App\Dto\Service\ServiceRequestDto;
use App\Entity\Service as ServiceEntity;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateServiceEntityAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id, ServiceRequestDto $dto): void
    {
        $this->em->find(ServiceEntity::class, $id)
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setPrice($dto->price)
            ->setIsMain($dto->isMain)
            ->setIsActive($dto->isActive)
            ->setKey($dto->isMain ? substr($dto->title['uz'], 0, 1) : null);
        $this->em->flush();
    }
}
