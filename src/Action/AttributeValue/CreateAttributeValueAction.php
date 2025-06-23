<?php

declare(strict_types=1);

namespace App\Action\AttributeValue;

use App\Dto\AttributeValue\AttributeValueDto;
use App\Dto\AttributeValue\AttributeValueRequestDto;
use App\Entity\Attribute;
use App\Entity\AttributeValue;
use Doctrine\ORM\EntityManagerInterface;

final class CreateAttributeValueAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(AttributeValueRequestDto $dto): AttributeValueDto
    {
        $attributeValue = (new AttributeValue())
            ->setTitle($dto->title)
            ->setAttribute(
                $this->em->getReference(Attribute::class, $dto->attributeId)
            );
        $this->em->persist($attributeValue);

        return AttributeValueDto::fromEntity($attributeValue);
    }
}
