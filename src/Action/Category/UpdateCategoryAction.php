<?php

declare(strict_types=1);

namespace App\Action\Category;

use App\Dto\Category\CategoryRequestDto;
use App\Entity\Category;
use App\Enum\AnnouncementType;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateCategoryAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private CategoryRepository $repo
    ) {}
    
    public function __invoke(int $id, CategoryRequestDto $dto): void
    {
        $category = $this->repo->findById($id);
        $category->setTitle($dto->title)->setType(AnnouncementType::from($dto->type));

        if ($dto->parentId !== null) {
            $parent = $this->em->getReference(Category::class, $dto->parentId);
            $category->setParent($parent);
        } elseif ($dto->parentId === null) {
            $category->setParent(null);
        }
        
        $this->em->flush();
    }
}
