<?php

declare(strict_types=1);

namespace App\Action\Category;

use App\Dto\Category\CategoryDto;
use App\Dto\Category\CategoryRequestDto;
use App\Entity\Category;
use App\Enum\AnnouncementType;
use Doctrine\ORM\EntityManagerInterface;

final class CreateCategoryAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(CategoryRequestDto $dto): CategoryDto
    {
        $category = (new Category())
            ->setTitle($dto->title)
            ->setType(AnnouncementType::from($dto->type));

        if (null !== $dto->parentId) {
            $parent = $this->em->getReference(Category::class, $dto->parentId);
            $category->setParent($parent);
        }

        $this->em->persist($category);
        $this->em->flush();

        return CategoryDto::fromEntity($category);
    }
}
