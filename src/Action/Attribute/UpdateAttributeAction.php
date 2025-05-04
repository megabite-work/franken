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
    ) {}

    public function __invoke(int $id, AttributeRequestDto $dto): void
    {
        $attribute = $this->repo->findByIdWithAttributeCategoryServices($id);
        $attribute->setTitle($dto->title)
            ->setType($dto->type)
            ->setOrder($dto->order)
            ->setHasComment($dto->hasComment)
            ->setHasOther($dto->hasOther)
            ->setIsMultipleSelect($dto->isMultipleSelect);

        if ($dto->newCategoryId !== null || $dto->newServiceId !== null) {
            $category = $this->em->getReference(Category::class, $dto->categoryId);
            $service = $this->em->getReference(Service::class, $dto->serviceId);
            $newCategory = $dto->newCategoryId ? $this->em->getReference(Category::class, $dto->newCategoryId) : $category;
            $newService = $dto->newServiceId ? $this->em->getReference(Service::class, $dto->newServiceId) : $service;
            $newAttributeCategoryService = $this->em
                ->getRepository(AttributeCategoryService::class)
                ->findOneBy(['category' => $newCategory, 'service' => $newService, 'attribute' => $attribute]);
            $attributeCategoryService = $this->em
                ->getRepository(AttributeCategoryService::class)
                ->findOneBy(['category' => $category, 'service' => $service, 'attribute' => $attribute]);

            if ($newAttributeCategoryService === null) {
                $attributeCategoryService->setCategory($newCategory)
                    ->setService($newService);
            } else {
                $this->em->remove($attributeCategoryService);
            }
        }

        $this->em->flush();
    }
}
