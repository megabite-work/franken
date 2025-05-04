<?php

declare(strict_types=1);

namespace App\Action\CategoryService;

use App\Entity\CategoryServiceEntity;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteCategoryServiceAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id): void
    {
        $category = $this->em->find(CategoryServiceEntity::class, $id);
        $this->em->remove($category);
        $this->em->flush();
    }
}
