<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeRequestDto;
use App\Entity\Attribute;
use App\Entity\AttributeCategoryService;
use App\Entity\AttributeValue;
use App\Entity\Category;
use App\Entity\Service;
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
        $service = $this->em->getReference(Service::class, $dto->serviceId);
        $lastPosition = $this->em
            ->getRepository(AttributeCategoryService::class)
            ->getLastPositionByType($category, $service, $dto->viewType);
        $attributeCategoryService = (new AttributeCategoryService())
            ->setCategory($category)
            ->setService($service)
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
