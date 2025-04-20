<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Response\ListResponse;
use App\Dto\Service\ServiceDto;
use App\Dto\Service\ServiceQueryDto;
use App\Dto\Service\ServiceRequestDto;
use App\Entity\AttributeCategoryService;
use App\Entity\Category;
use App\Entity\Service as ServiceEntity;
use App\Entity\Service;
use Doctrine\ORM\EntityManagerInterface;

final class ServiceManager
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function create(ServiceRequestDto $dto): void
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
    }

    public function update(int $id, ServiceRequestDto $dto): void
    {
        $this->em->find(ServiceEntity::class, $id)
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setPrice($dto->price)
            ->setIsMain($dto->isMain)
            ->setIsActive($dto->isActive)
            ->setKey($dto->isMain ? substr($dto->title['uz'], 0, 1) : null);
    }

    public function sync(int $id, ServiceRequestDto $dto): void
    {
        if (empty($dto->categoryIds)) {
            return;
        }

        $existingCategoryIds = $this->em->getRepository(ServiceEntity::class)->sync($id, $dto->categoryIds);
        $service = $this->em->getReference(Service::class, $id);
        $categories = $this->em->getRepository(Category::class)->findBy(['id' => $dto->categoryIds]);

        foreach ($categories as $category) {
            if (! \in_array($category->getId(), $existingCategoryIds, true)) {
                $attributeCategoryService = (new AttributeCategoryService())
                    ->setCategory($category)
                    ->setService($service);
                $this->em->persist($attributeCategoryService);
            }
        }
    }

    public function delete(int $id): void
    {
        $service = $this->em->find(ServiceEntity::class, $id);
        $this->em->remove($service);
    }

    public function restore(int $id): void
    {
        $service = $this->em->find(ServiceEntity::class, $id);
        $service->setDeletedAt(null);
    }

    public function list(ServiceQueryDto $dto): ListResponse
    {
        $data = $this->em->getRepository(ServiceEntity::class)->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = ServiceDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id): ServiceDto
    {
        return ServiceDto::fromEntity(
            $this->em->getRepository(ServiceEntity::class)->findById($id)
        );
    }
}
