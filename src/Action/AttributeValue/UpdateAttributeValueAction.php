<?php

declare(strict_types=1);

namespace App\Action\AttributeValue;

use App\Dto\AttributeValue\AttributeValueRequestDto;
use App\Entity\Attribute;
use App\Repository\AttributeValueRepository;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateAttributeValueAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AttributeValueRepository $repo,
    ) {
    }

    public function __invoke(int $id, AttributeValueRequestDto $dto): void
    {
        $attributeValue = $this->repo->findById($id);
        $attributeValue->setTitle($dto->title)
            ->setAttribute(
                $this->em->getReference(Attribute::class, $dto->attributeId)
            );
        $this->em->flush();
    }
}
