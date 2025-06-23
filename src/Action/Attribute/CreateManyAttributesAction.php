<?php

declare(strict_types=1);

namespace App\Action\Attribute;

use App\Dto\Attribute\AttributeDto;
use App\Dto\Attribute\AttributeRequestDto;
use App\Entity\Attribute;
use App\Exception\ErrorException;
use Doctrine\ORM\EntityManagerInterface;

final class CreateManyAttributesAction
{
    public function __construct(
        private CreateAttributeAction $createAttributeAction,
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(array $dtos): array
    {
        try {
            $this->em->beginTransaction();
            $attributes = array_map(
                fn (AttributeRequestDto $dto) => ($this->createAttributeAction)($dto),
                $dtos
            );
            $this->em->flush();
            $this->em->commit();
        } catch (\Throwable $th) {
            $this->em->rollback();
            throw new ErrorException('Attribute', $th->getMessage());
        }

        $result = [];
        /** @var Attribute $attribute */
        foreach ($attributes as $attribute) {
            $attribute->setKey('key_'.$attribute->getId());
            $result[] = AttributeDto::fromEntity($attribute);
        }

        $this->em->flush();

        return $result;
    }
}
