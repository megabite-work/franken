<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeDto;
use App\Dto\Attribute\AttributeRequestDto;
use App\Entity\Attribute;
use Doctrine\ORM\EntityManagerInterface;

final class CreateAttributeAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(AttributeRequestDto $dto): AttributeDto
    {
        $attribute = (new Attribute())
            ->setTitle($dto->title)
            ->setKey(strtolower($dto->title['uz']));
        $this->em->persist($attribute);
        $this->em->flush();

        return AttributeDto::fromEntity($attribute);
    }
}
