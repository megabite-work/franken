<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Response\ListResponse;
use App\Dto\Service\ServiceDto;
use App\Dto\Service\ServiceQueryDto;
use App\Dto\Service\ServiceRequestDto;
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
        $key = $dto->isMain ? substr($dto->title['uz'], 0, 1) : null;
        $service = (new ServiceEntity())
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setPrice($dto->price)
            ->setIsMain($dto->isMain)
            ->setKey($key);
            
        if ($dto->categoryId !== null) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $service->addCategory($category);
        }

        $this->em->persist($service);
    }

    public function update(int $id, ServiceRequestDto $dto): void
    {
        $service = $this->serviceRepository->findById($id);
        $service->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setPrice($dto->price)
            ->setIsMain($dto->isMain);

        if ($dto->categoryId !== null) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $service->addCategory($category);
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

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            if ($dto->withCategories) {
                $entity = ServiceDto::fromEntityWithCategories($entity);
            } else {
                $entity = ServiceDto::fromEntity($entity);
            }
        });

        return new ListResponse($data);
    }

    public function show(int $id): ServiceDto
    {
        return ServiceDto::fromEntityFull(
            $this->serviceRepository->findById($id)
        );
    }
}
