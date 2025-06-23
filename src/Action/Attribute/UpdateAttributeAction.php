<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeRequestDto;
use App\Entity\AttributeCategoryService;
use App\Entity\Category;
use App\Entity\Service;
use App\Repository\AttributeRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateAttributeAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AttributeRepository $repo,
    ) {
    }

    public function __invoke(int $id, AttributeRequestDto $dto): void
    {
        $attribute = $this->repo->findByIdWithAttributeCategoryServices($id);
        $attribute->setTitle($dto->title)
            ->setType($dto->type)
            ->setHasComment($dto->hasComment)
            ->setHasOther($dto->hasOther)
            ->setIsMultipleSelect($dto->isMultipleSelect);
        $category = $this->em->getReference(Category::class, $dto->categoryId);
        $service = $this->em->getReference(Service::class, $dto->serviceId);
        $attributeCategoryService = $this->em
            ->getRepository(AttributeCategoryService::class)
            ->findOneBy(['category' => $category, 'service' => $service, 'attribute' => $attribute]);

        if (null === $attributeCategoryService) {
            $attributeCategoryService = (new AttributeCategoryService())
                ->setCategory($category)
                ->setAttribute($attribute)
                ->setService($service)
                ->setPosition($dto->position)
                ->setType($dto->viewType)
                ->setIsActive($dto->isActive);
            $this->em->persist($attributeCategoryService);
        } else {
            $attributeCategoryService
                ->setPosition($dto->position)
                ->setIsActive($dto->isActive);
        }

        $this->em->flush();
    }
}
