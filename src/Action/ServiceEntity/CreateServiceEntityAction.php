<?php

declare(strict_types=1);

namespace App\Action\ServiceEntity;

use App\Dto\Service\ServiceDto;
use App\Dto\Service\ServiceRequestDto;
use App\Entity\Service as ServiceEntity;
use Doctrine\ORM\EntityManagerInterface;

final class CreateServiceEntityAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(ServiceRequestDto $dto): ServiceDto
    {
        $key = $dto->isMain ? substr($dto->title['uz'], 0, 1) : null;
        $service = (new ServiceEntity())
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setPrice($dto->price)
            ->setIsMain($dto->isMain)
            ->setIsActive($dto->isActive)
            ->setKey($key);
        $this->em->persist($service);
        $this->em->flush();

        return ServiceDto::fromEntity($service);
    }
}
