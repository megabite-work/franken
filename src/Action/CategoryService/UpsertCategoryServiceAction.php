<?php

declare(strict_types=1);

namespace App\Action\CategoryService;

use App\Dto\CategoryServiceEntity\CategoryServiceEntityDto;
use App\Dto\CategoryServiceEntity\CategoryServiceEntityRequestDto;
use App\Entity\Category;
use App\Entity\CategoryServiceEntity;
use App\Entity\Service;
use App\Repository\CategoryServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpsertCategoryServiceAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private CategoryServiceEntityRepository $repo
    ) {}

    public function __invoke(CategoryServiceEntityRequestDto $dto): CategoryServiceEntityDto
    {
        $category = $this->em->find(Category::class, $dto->categoryId);
        $service = $this->em->find(Service::class, $dto->serviceId);
        $categoryServiceEntity = $this->repo
            ->findOneBy(['category' => $category, 'service' => $service]);

        if ($categoryServiceEntity) {
            $categoryServiceEntity = (new CategoryServiceEntity())
                ->setCategory($category)
                ->setService($service);
        }

        $categoryServiceEntity->setIsActive($dto->isActive);
        $this->em->persist($categoryServiceEntity);
        $this->em->flush();

        return CategoryServiceEntityDto::fromEntity($categoryServiceEntity);
    }
}
