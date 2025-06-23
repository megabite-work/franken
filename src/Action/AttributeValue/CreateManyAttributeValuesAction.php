<?php

declare(strict_types=1);

namespace App\Action\AttributeValue;

use App\Dto\AttributeValue\AttributeValueRequestDto;
use App\Exception\ErrorException;
use Doctrine\ORM\EntityManagerInterface;

final class CreateManyAttributeValuesAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private CreateAttributeValueAction $createAttributeValueAction,
    ) {
    }

    public function __invoke(array $dtos): array
    {
        try {
            $this->em->beginTransaction();
            $result = \array_map(
                fn (AttributeValueRequestDto $dto) => ($this->createAttributeValueAction)($dto),
                $dtos
            );
            $this->em->flush();
            $this->em->commit();

            return $result;
        } catch (\Throwable $th) {
            $this->em->rollback();
            throw new ErrorException('AttributeValue', $th->getMessage());
        }
    }
}
