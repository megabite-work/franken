<?php

declare(strict_types=1);

namespace App\Action\Service;

use App\Dto\Service\ServiceDto;
use App\Dto\Service\ServiceRequestDto;
use App\Entity\File;
use App\Entity\Service;
use App\Enum\AnnouncementType;
use Doctrine\ORM\EntityManagerInterface;

final class CreateServiceEntityAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(ServiceRequestDto $dto): ServiceDto
    {
        $service = (new Service())
            ->setAnnouncementType(AnnouncementType::from($dto->announcementType))
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setType($dto->type)
            ->setIsActive($dto->isActive)
            ->setSort($dto->sort);

        if (is_numeric($dto->price)) {
            $service->setPrice((float) $dto->price);
        } else {
            $service->setPriceOption($dto->price);
        }
        $this->em->persist($service);
        $this->em->flush();

        $file = $this
            ->em
            ->getRepository(File::class)
            ->findOneBy(['path' => $dto->image, 'targetId' => null]);
        $file->setTargetId($service->getId())
            ->setTargetClass('service');
        $this->em->flush();

        return ServiceDto::fromEntity($service);
    }
}
