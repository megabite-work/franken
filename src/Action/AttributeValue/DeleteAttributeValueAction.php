<?php

declare(strict_types=1);

namespace App\Action\AttributeValue;

use App\Entity\AttributeValue;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteAttributeValueAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $attributeValue = $this->em->find(AttributeValue::class, $id);
        $this->em->remove($attributeValue);
        $this->em->flush();
    }
}
