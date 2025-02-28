<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Base\ListResponseDto;
use App\Dto\Category\CategoryDto;
use App\Dto\Category\CategoryQueryDto;
use App\Dto\Category\CategoryRequestDto;
use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;

final class CategoryService
{
    public function __construct(
        private EntityManagerInterface $em,
        private CategoryRepository $categoryRepository
    ) {}

    public function create(CategoryRequestDto $dto): void
    {
        $category = (new Category())->setTitle($dto->getTitle());

        if ($dto->parentId !== null) {
            $parent = $this->em->getReference(Category::class, $dto->parentId);
            $category->setParent($parent);
        }

        $this->em->persist($category);
        $this->em->flush();
    }

    public function update(int $id, CategoryRequestDto $dto): void
    {
        $category = $this->categoryRepository->findById($id);
        $category->setTitle($dto->getTitle());
        
        if ($dto->parentId !== null && $category->getParent()?->getId() !== $dto->parentId) {
            $parent = $this->em->getReference(Category::class, $dto->parentId);
            $category->setParent($parent);
        }

        $this->em->flush();
    }

    public function list(CategoryQueryDto $dto): ListResponseDto
    {
        $data = $this->categoryRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            if ($dto->withParent && $dto->withChildrens) {
                $entity = CategoryDto::fromEntityFull($entity);
            } else if ($dto->withParent) {
                $entity = CategoryDto::fromEntityWithParent($entity);
            } else if ($dto->withChildrens) {
                $entity = CategoryDto::fromEntityWithChildrens($entity);
            } else {
                $entity = CategoryDto::fromEntity($entity);
            }
        });

        return new ListResponseDto($data);
    }

    public function show(int $id): CategoryDto
    {
        return CategoryDto::fromEntityFull($this->categoryRepository->findById($id));
    }

    public function delete(int $id): void
    {
        $category = $this->categoryRepository->find($id);
        $this->em->remove($category);
        $this->em->flush();
    }
}
