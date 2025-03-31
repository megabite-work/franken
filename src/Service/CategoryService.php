<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Category\CategoryDto;
use App\Dto\Category\CategoryQueryDto;
use App\Dto\Category\CategoryRequestDto;
use App\Dto\Response\ListResponse;
use App\Entity\Category;
use App\Exception\ErrorException;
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
        $category = (new Category())->setTitle($dto->title);

        if ($dto->parentId !== null) {
            $parent = $this->em->getReference(Category::class, $dto->parentId);
            $category->setParent($parent);
        }

        $this->em->persist($category);
    }

    public function update(int $id, CategoryRequestDto $dto): void
    {
        $category = $this->categoryRepository->findById($id);
        $category->setTitle($dto->title);

        if ($dto->parentId !== null && $category->getParent()?->getId() !== $dto->parentId) {
            $parent = $this->em->getReference(Category::class, $dto->parentId);
            $category->setParent($parent);
        } elseif ($dto->parentId === null) {
            $category->setParent(null);
        }
    }

    public function delete(int $id, ?bool $force): void
    {
        $category = $this->categoryRepository->findById($id);

        if ($category->getChildrens()->isEmpty() === false) {
            if ($force === true) {
                foreach ($category->getChildrens() as $child) {
                    $this->em->remove($child);
                }
            } else {
                throw new ErrorException('Category', 'Category has childrens');
            }
        }

        $this->em->remove($category);
    }

    public function restore(int $id, ?bool $withChildren): void
    {
        $category = $this->categoryRepository->findById($id);

        if ($category->getChildrens()->isEmpty() === false && $withChildren === true) {
            foreach ($category->getChildrens() as $child) {
                $child->setDeletedAt(null);
            }
        }

        $category->setDeletedAt(null);
    }

    public function list(CategoryQueryDto $dto): ListResponse
    {
        $data = $this->categoryRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            if ($dto->withParent && $dto->withChildrens) {
                $entity = CategoryDto::fromEntityFull($entity);
            } elseif ($dto->withParent) {
                $entity = CategoryDto::fromEntityWithParent($entity);
            } elseif ($dto->withChildrens) {
                $entity = CategoryDto::fromEntityWithChildrens($entity);
            } else {
                $entity = CategoryDto::fromEntity($entity);
            }
        });

        return new ListResponse($data);
    }

    public function show(int $id): CategoryDto
    {
        return CategoryDto::fromEntityFull(
            $this->categoryRepository->findById($id)
        );
    }
}
