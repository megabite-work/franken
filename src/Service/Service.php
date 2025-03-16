<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Response\ListResponse;
use App\Dto\Service\ServiceDto;
use App\Dto\Service\ServiceQueryDto;
use App\Dto\Service\ServiceRequestDto;
use App\Entity\AttributeCategoryService;
use App\Entity\Category;
use App\Entity\Service as ServiceEntity;
use App\Repository\ServiceRepository;
use Doctrine\ORM\EntityManagerInterface;

final class Service
{
    public function __construct(
        private EntityManagerInterface $em,
        private ServiceRepository $serviceRepository
    ) {}

    public function create(ServiceRequestDto $dto): void
    {
        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $key = $dto->isMain ? substr($dto->title['uz'], 0, 1) : null;
        $service = (new ServiceEntity())
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setPrice($dto->price)
            ->setIsMain($dto->isMain)
            ->setKey($key);
        $this->em->persist($service);
        $attributeCategoryService = (new AttributeCategoryService())
            ->setCategory($category)
            ->setService($service);
        $this->em->persist($attributeCategoryService);
    }

    public function update(int $id, ServiceRequestDto $dto): void
    {
        $service = $this->serviceRepository->findById($id);
        $service->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setPrice($dto->price)
            ->setIsMain($dto->isMain);

        if ($dto->newCategoryId !== null) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $newCategory = $this->em->getReference(Category::class, $dto->newCategoryId);
            $attributeCategoryServices = $this->em->getRepository(AttributeCategoryService::class)->findBy(['category' => $category, 'service' => $service]);
            
            foreach ($attributeCategoryServices as $attributeCategoryService) {
                $attributeCategoryService->setCategory($newCategory);
            }
        }
    }

    public function delete(int $id): void
    {
        $service = $this->serviceRepository->find($id);
        $this->em->remove($service);
    }

    public function list(ServiceQueryDto $dto): ListResponse
    {
        $data = $this->serviceRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = ServiceDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id): ServiceDto
    {
        return ServiceDto::fromEntity(
            $this->serviceRepository->findById($id)
        );
    }
}
