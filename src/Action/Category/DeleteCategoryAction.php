<?php

declare(strict_types=1);

namespace App\Action\Category;

use App\Exception\ErrorException;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteCategoryAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private CategoryRepository $repo,
    ) {
    }

    public function __invoke(int $id, ?bool $force): void
    {
        $category = $this->repo->findById($id);

        if (false === $category->getChildrens()->isEmpty()) {
            if (true === $force) {
                foreach ($category->getChildrens() as $child) {
                    $this->em->remove($child);
                }
            } else {
                throw new ErrorException('Category', 'Category has childrens');
            }
        }

        $this->em->remove($category);
        $this->em->flush();
    }
}
