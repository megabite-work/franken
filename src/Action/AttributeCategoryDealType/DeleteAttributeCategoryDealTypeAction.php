<?php

declare(strict_types=1);

namespace App\Action\AttributeCategoryDealType;

use App\Entity\AttributeCategoryDealType;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteAttributeCategoryDealTypeAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id): void
    {
        $attribute = $this->em->find(AttributeCategoryDealType::class, $id);
        $this->em->remove($attribute);
        $this->em->flush();
    }
}
