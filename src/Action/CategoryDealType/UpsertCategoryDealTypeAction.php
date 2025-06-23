<?php

declare(strict_types=1);

namespace App\Action\CategoryDealType;

use App\Dto\CategoryDealType\CategoryDealTypeDto;
use App\Dto\CategoryDealType\CategoryDealTypeRequestDto;
use App\Entity\Category;
use App\Entity\CategoryDealType;
use App\Enum\DealType;
use App\Repository\CategoryDealTypeRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpsertCategoryDealTypeAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private CategoryDealTypeRepository $repo,
    ) {
    }

    public function __invoke(CategoryDealTypeRequestDto $dto): CategoryDealTypeDto
    {
        $category = $this->em->find(Category::class, $dto->categoryId);
        $cdt = $this->repo
            ->findOneBy(['category' => $category, 'dealType' => DealType::from($dto->dealType)]);

        if (null === $cdt) {
            $cdt = (new CategoryDealType())
                ->setCategory($category)
                ->setDealType(DealType::from($dto->dealType));
        }

        $cdt->setActive($dto->isActive);
        $this->em->persist($cdt);
        $this->em->flush();

        return CategoryDealTypeDto::fromEntity($cdt);
    }
}
