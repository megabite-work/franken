<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeRequestDto;
use App\Entity\Attribute;
use App\Entity\AttributeCategoryDealType;
use App\Entity\AttributeValue;
use App\Entity\Category;
use App\Enum\DealType;
use Doctrine\ORM\EntityManagerInterface;

final class CreateAttributeAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(AttributeRequestDto $dto): Attribute
    {
        $attribute = (new Attribute())
            ->setTitle($dto->title)
            ->setType($dto->type)
            ->setHasComment($dto->hasComment)
            ->setHasOther($dto->hasOther)
            ->setIsMultipleSelect($dto->isMultipleSelect);
        $this->em->persist($attribute);

        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $lastPosition = $this->em
            ->getRepository(AttributeCategoryDealType::class)
            ->getLastPositionByType($category, DealType::from($dto->dealType), $dto->viewType);
        $attributeCategoryService = (new AttributeCategoryDealType())
            ->setCategory($category)
            ->setDealType(DealType::from($dto->dealType))
            ->setAttribute($attribute)
            ->setPosition($lastPosition)
            ->setType($dto->viewType)
            ->setIsActive($dto->isActive);
        $this->em->persist($attributeCategoryService);

        if ($dto->attributeValues) {
            foreach ($dto->attributeValues as $attributeValue) {
                $attributeValue = (new AttributeValue())
                    ->setAttribute($attribute)
                    ->setTitle($attributeValue);
                $this->em->persist($attributeValue);
            }
        }

        return $attribute;
    }
}
