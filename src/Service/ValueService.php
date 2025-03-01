<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Base\ListResponseDto;
use App\Dto\Value\ValueDto;
use App\Dto\Value\ValueQueryDto;
use App\Dto\Value\ValueRequestDto;
use App\Entity\Attribute;
use App\Entity\Value;
use App\Exception\ErrorException;
use App\Repository\ValueRepository;
use Doctrine\ORM\EntityManagerInterface;

final class ValueService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValueRepository $valueRepository
    ) {}

    public function createValues(array $dtos): void
    {
        try {
            $this->em->beginTransaction();
            $values = array_map(
                fn(ValueRequestDto $dto) => $this->create($dto),
                $dtos
            );
            $this->em->flush();
            $this->em->commit();
        } catch (\Throwable $th) {
            $this->em->rollback();
            throw new ErrorException('Value', $th->getMessage());
        }
    }

    public function create(ValueRequestDto $dto): Value
    {
        $value = (new Value())
            ->setTitle($dto->title)
            ->setAttribute(
                $this->em->getReference(Attribute::class, $dto->attributeId)
            );
        $this->em->persist($value);

        return $value;
    }

    public function update(int $id, ValueRequestDto $dto): void
    {
        $value = $this->valueRepository->findById($id);
        $value->setTitle($dto->title)
            ->setAttribute(
                $this->em->getReference(Attribute::class, $dto->attributeId)
            );
        $this->em->flush();
    }

    public function list(ValueQueryDto $dto): ListResponseDto
    {
        $data = $this->valueRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $entity = $dto->withAttribute
                ? ValueDto::fromEntityFull($entity)
                : ValueDto::fromEntity($entity);
        });

        return new ListResponseDto($data);
    }

    public function show(int $id): ValueDto
    {
        return ValueDto::fromEntityFull(
            $this->valueRepository->findById($id)
        );
    }

    public function delete(int $id): void
    {
        $value = $this->valueRepository->find($id);
        $this->em->remove($value);
        $this->em->flush();
    }
}
