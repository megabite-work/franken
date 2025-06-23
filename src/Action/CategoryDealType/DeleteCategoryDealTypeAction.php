<?php

declare(strict_types=1);

namespace App\Action\CategoryDealType;

use App\Entity\CategoryDealType;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteCategoryDealTypeAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $entity = $this->em->find(CategoryDealType::class, $id);
        $this->em->remove($entity);
        $this->em->flush();
    }
}
