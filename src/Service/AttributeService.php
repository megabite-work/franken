<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Attribute\AttributeDto;
use App\Dto\Attribute\AttributeQueryDto;
use App\Dto\Attribute\AttributeRequestDto;
use App\Dto\Base\ListResponseDto;
use App\Entity\Attribute;
use App\Entity\Category;
use App\Entity\Value;
use App\Repository\AttributeRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AttributeService
{
    public function __construct(
        private EntityManagerInterface $em,
        private AttributeRepository $attributeRepository
    ) {}

    public function create(AttributeRequestDto $dto): void
    {
        $attribute = (new Attribute())
            ->setTitle($dto->getTitle())
            ->setType($dto->type);

        if ($dto->categoryId !== null) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $attribute->addCategory($category);
        }

        $this->em->persist($attribute);
        $this->em->flush();

        if ($dto->getValues()) {
            foreach ($dto->getValues() as $value) {
                $value = (new Value())
                    ->setAttribute($attribute)
                    ->setTitle($value);

                $this->em->persist($value);
            }
        }

        $attribute->setKey('key_' . $attribute->getId());
        $this->em->flush();
    }

    public function update(int $id, AttributeRequestDto $dto): void
    {
        $attribute = $this->attributeRepository->findById($id);
        $attribute->setTitle($dto->getTitle())->setType($dto->type);

        if ($dto->categoryId !== null) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $attribute->addCategory($category);
        }

        $this->em->flush();
    }

    public function list(AttributeQueryDto $dto): ListResponseDto
    {
        $data = $this->attributeRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            if ($dto->withCategories && $dto->withValues) {
                $entity = AttributeDto::fromEntityFull($entity);
            } else if ($dto->withCategories) {
                $entity = AttributeDto::fromEntityWithCategories($entity);
            } else if ($dto->withValues) {
                $entity = AttributeDto::fromEntityWithValues($entity);
            } else {
                $entity = AttributeDto::fromEntity($entity);
            }
        });

        return new ListResponseDto($data);
    }

    public function show(int $id): AttributeDto
    {
        return AttributeDto::fromEntityFull(
            $this->attributeRepository->findByIdWithCategoriesAndValues($id)
        );
    }

    public function delete(int $id): void
    {
        $attribute = $this->attributeRepository->find($id);
        $this->em->remove($attribute);
        $this->em->flush();
    }
}
