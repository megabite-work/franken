<?php

declare(strict_types=1);

namespace App\Action\Service;

use App\Dto\Service\ServiceRequestDto;
use App\Entity\File;
use App\Entity\Service;
use App\Enum\AnnouncementType;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateServiceEntityAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id, ServiceRequestDto $dto): void
    {
        $service = $this->em->find(Service::class, $id);

        $service
            ->setAnnouncementType(AnnouncementType::from($dto->announcementType))
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setType($dto->type)
            ->setIsActive($dto->isActive)
            ->setSort($dto->sort);

        if (is_numeric($dto->price)) {
            $service->setPrice((float) $dto->price);
            $service->setPriceOption(null);
        } else {
            $service->setPrice(null);
            $service->setPriceOption($dto->price);
        }

        if ($dto->image !== $service->getImage()) {
            $file = $this
                ->em
                ->getRepository(File::class)
                ->findOneBy(['path' => $dto->image, 'targetClass' => null, 'targetId' => null]);
            $file->setTargetId($id)->setTargetClass('service');
            $oldFile = $this
                ->em
                ->getRepository(File::class)
                ->findOneBy(['path' => $service->getImage(), 'targetClass' => 'service', 'targetId' => $id]);
            if ($oldFile) {
                $this->em->remove($oldFile);
            }
        }

        $this->em->flush();
    }
}
