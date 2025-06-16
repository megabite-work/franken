<?php

declare(strict_types=1);

namespace App\Action\ServiceEntity;

use App\Dto\Service\ServiceDto;
use App\Dto\Service\ServiceRequestDto;
use App\Entity\Category;
use App\Entity\CategoryServiceEntity;
use App\Entity\File;
use App\Entity\Service as ServiceEntity;
use Doctrine\ORM\EntityManagerInterface;

final class CreateServiceEntityAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(ServiceRequestDto $dto): ServiceDto
    {
        $service = (new ServiceEntity())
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
        $categoryService = (new CategoryServiceEntity())
            ->setCategory($this->em->getReference(Category::class, $dto->categoryId))
            ->setService($service)
            ->setIsActive($dto->isActive);
        $this->em->persist($categoryService);
        $this->em->flush();

        $file = $this->em->getRepository(File::class)->findOneBy(['path' => $dto->image, 'targetId' => null]);
        $file->setTargetId($service->getId())
            ->setTargetClass('banner');
        $this->em->flush();

        return ServiceDto::fromEntity($service);
    }
}
