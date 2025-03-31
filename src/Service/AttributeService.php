<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Attribute\AttributeDto;
use App\Dto\Attribute\AttributeQueryDto;
use App\Dto\Attribute\AttributeRequestDto;
use App\Dto\Response\ListResponse;
use App\Entity\Attribute;
use App\Entity\AttributeCategoryService;
use App\Entity\AttributeValue;
use App\Entity\Category;
use App\Entity\Service;
use App\Exception\ErrorException;
use App\Repository\AttributeRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AttributeService
{
    public function __construct(
        private EntityManagerInterface $em,
        private AttributeRepository $attributeRepository
    ) {}

    public function createAttributes(array $dtos): void
    {
        try {
            $this->em->beginTransaction();
            $attributes = array_map(
                fn(AttributeRequestDto $dto) => $this->create($dto),
                $dtos
            );
            $this->em->flush();
            $this->em->commit();
        } catch (\Throwable $th) {
            $this->em->rollback();
            throw new ErrorException('Attribute', $th->getMessage());
        }

        foreach ($attributes as $attribute) {
            $attribute->setKey('key_' . $attribute->getId());
        }
    }

    public function create(AttributeRequestDto $dto): Attribute
    {
        $attribute = (new Attribute())
            ->setTitle($dto->title)
            ->setType($dto->type)
            ->setOrder($dto->order)
            ->setHasComment($dto->hasComment)
            ->setHasOther($dto->hasOther)
            ->setIsMultipleSelect($dto->isMultipleSelect);
        $this->em->persist($attribute);

        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $service = $this->em->getReference(Service::class, $dto->serviceId);
        $attributeCategoryService = (new AttributeCategoryService())
            ->setCategory($category)
            ->setService($service)
            ->setAttribute($attribute);
        $this->em->persist($attributeCategoryService);

        if ($dto->attributeValues) {
            foreach ($dto->attributeValues as $attributeValue) {
                $attributeValue = (new AttributeValue())
                    ->setAttribute($attribute)
                    ->setTitle($attributeValue);

                $this->em->persist($attributeValue);
            }
        }

        return $attribute;
    }

    public function update(int $id, AttributeRequestDto $dto): void
    {
        $attribute = $this->attributeRepository->findByIdWithAttributeCategoryServices($id);
        $attribute->setTitle($dto->title)
            ->setType($dto->type)
            ->setOrder($dto->order)
            ->setHasComment($dto->hasComment)
            ->setHasOther($dto->hasOther)
            ->setIsMultipleSelect($dto->isMultipleSelect);

        if ($dto->newCategoryId !== null || $dto->newServiceId !== null) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $service = $this->em->getReference(Service::class, $dto->serviceId);
            $newCategory = $dto->newCategoryId ? $this->em->getReference(Category::class, $dto->newCategoryId) : $category;
            $newService = $dto->newServiceId ? $this->em->getReference(Service::class, $dto->newServiceId) : $service;
            $newAttributeCategoryService = $this->em
                ->getRepository(AttributeCategoryService::class)
                ->findOneBy(['category' => $newCategory, 'service' => $newService, 'attribute' => $attribute]);
            $attributeCategoryService = $this->em
                ->getRepository(AttributeCategoryService::class)
                ->findOneBy(['category' => $category, 'service' => $service, 'attribute' => $attribute]);

            if ($newAttributeCategoryService === null) {
                $attributeCategoryService->setCategory($newCategory)
                    ->setService($newService);
            } else {
                $this->em->remove($attributeCategoryService);
            }
        }
    }

    public function delete(int $id): void
    {
        $attribute = $this->attributeRepository->find($id);
        $this->em->remove($attribute);
    }

    public function restore(int $id): void
    {
        $attribute = $this->attributeRepository->find($id);
        $attribute->setDeletedAt(null);
    }

    public function list(AttributeQueryDto $dto): ListResponse
    {
        $data = $this->attributeRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $entity = $dto->withAttributeValues
                ? AttributeDto::fromEntityFull($entity)
                : AttributeDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id): AttributeDto
    {
        return AttributeDto::fromEntityFull(
            $this->attributeRepository->findById($id)
        );
    }
}
