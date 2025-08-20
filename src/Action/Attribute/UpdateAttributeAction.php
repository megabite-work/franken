<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeRequestDto;
use App\Entity\AttributeCategoryDealType;
use App\Entity\AttributeValue;
use App\Entity\Category;
use App\Enum\DealType;
use App\Repository\AttributeRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateAttributeAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AttributeRepository $repo,
    ) {}

    public function __invoke(int $id, AttributeRequestDto $dto): void
    {
        $attribute = $this->repo->findByIdWithAttributeCategoryDealTypes($id);
        $attribute->setTitle($dto->title)
            ->setType($dto->type)
            ->setHasComment($dto->hasComment)
            ->setHasOther($dto->hasOther)
            ->setIsMultipleSelect($dto->isMultipleSelect);
        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $attributeCategoryService = $this->em
            ->getRepository(AttributeCategoryDealType::class)
            ->findOneBy(['category' => $category, 'dealType' => DealType::from($dto->dealType), 'attribute' => $attribute]);

        if (null === $attributeCategoryService) {
            $attributeCategoryService = (new AttributeCategoryDealType())
                ->setCategory($category)
                ->setAttribute($attribute)
                ->setDealType(DealType::from($dto->dealType))
                ->setPosition($dto->position)
                ->setType($dto->viewType)
                ->setIsActive($dto->isActive);
            $this->em->persist($attributeCategoryService);
        } else {
            $attributeCategoryService
                ->setPosition($dto->position)
                ->setIsActive($dto->isActive);
        }

        if ($dto->attributeValues) {
            $existingValues = $attribute->getAttributeValues();
            foreach ($existingValues as $existingValue) {
                $this->em->remove($existingValue);
            }

            foreach ($dto->attributeValues as $attributeValue) {
                $attributeValue = (new AttributeValue())
                    ->setAttribute($attribute)
                    ->setTitle($attributeValue);
                $this->em->persist($attributeValue);
            }
        }

        $this->em->flush();
    }
}
