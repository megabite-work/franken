<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Attribute\AttributeDto;
use App\Dto\Attribute\AttributeQueryDto;
use App\Dto\Attribute\AttributeRequestDto;
use App\Dto\Response\ListResponse;
use App\Entity\Attribute;
use App\Entity\AttributeValue;
use App\Entity\Category;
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

        $this->em->flush();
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

        if ($dto->categoryId !== null) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $attribute->addCategory($category);
        }

        $this->em->persist($attribute);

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
        $attribute = $this->attributeRepository->findById($id);
        $attribute->setTitle($dto->title)
            ->setType($dto->type)
            ->setOrder($dto->order)
            ->setHasComment($dto->hasComment)
            ->setHasOther($dto->hasOther)
            ->setIsMultipleSelect($dto->isMultipleSelect);

        if ($dto->categoryId !== null) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $attribute->addCategory($category);
        }

        $this->em->flush();
    }

    public function list(AttributeQueryDto $dto): ListResponse
    {
        $data = $this->attributeRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            if ($dto->withCategories && $dto->withAttributeValues) {
                $entity = AttributeDto::fromEntityFull($entity);
            } else if ($dto->withCategories) {
                $entity = AttributeDto::fromEntityWithCategories($entity);
            } else if ($dto->withAttributeValues) {
                $entity = AttributeDto::fromEntityWithAttributeValues($entity);
            } else {
                $entity = AttributeDto::fromEntity($entity);
            }
        });

        return new ListResponse($data);
    }

    public function show(int $id): AttributeDto
    {
        return AttributeDto::fromEntityFull(
            $this->attributeRepository->findByIdWithCategoriesAndAttributeValues($id)
        );
    }

    public function delete(int $id): void
    {
        $attribute = $this->attributeRepository->find($id);
        $this->em->remove($attribute);
        $this->em->flush();
    }
}
