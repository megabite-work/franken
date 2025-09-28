<?php

declare(strict_types=1);

namespace App\Action\AttributeCategoryDealType;

use App\Dto\AttributeCategoryDealType\AttributeCategoryDealTypeDto;
use App\Dto\AttributeCategoryDealType\UpsertAttributeCategoryDealTypeValueDto;
use App\Enum\InputType;
use App\Repository\AttributeCategoryDealTypeRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpsertAttributeCategoryDealTypeValueAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AttributeCategoryDealTypeRepository $repo
    ) {}

    public function __invoke(int $id, UpsertAttributeCategoryDealTypeValueDto $dto): AttributeCategoryDealTypeDto
    {
        $acd = $this->repo->findByIdWithAttribute($id);
        $acd->setType(InputType::from($dto->type))
            ->setValues($dto->values)
            ->setHasOtherField($dto->hasOtherField)
            ->setIsActive($dto->isActive)
            ->setIsRequired($dto->isRequired);
        $this->em->flush();

        return AttributeCategoryDealTypeDto::fromEntity($acd);
    }
}
