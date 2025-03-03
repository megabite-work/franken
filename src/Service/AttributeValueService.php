<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\AttributeValue\AttributeValueDto;
use App\Dto\AttributeValue\AttributeValueQueryDto;
use App\Dto\AttributeValue\AttributeValueRequestDto;
use App\Dto\Response\ListResponse;
use App\Entity\Attribute;
use App\Entity\AttributeValue;
use App\Exception\ErrorException;
use App\Repository\AttributeValueRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AttributeValueService
{
    public function __construct(
        private EntityManagerInterface $em,
        private AttributeValueRepository $attributeValueRepository
    ) {}

    public function createAttributeValues(array $dtos): void
    {
        try {
            $this->em->beginTransaction();
            \array_map(
                fn(AttributeValueRequestDto $dto) => $this->create($dto),
                $dtos
            );
            $this->em->flush();
            $this->em->commit();
        } catch (\Throwable $th) {
            $this->em->rollback();
            throw new ErrorException('AttributeValue', $th->getMessage());
        }
    }

    public function create(AttributeValueRequestDto $dto): AttributeValue
    {
        $attributeValue = (new AttributeValue())
            ->setTitle($dto->title)
            ->setAttribute(
                $this->em->getReference(Attribute::class, $dto->attributeId)
            );
        $this->em->persist($attributeValue);

        return $attributeValue;
    }

    public function update(int $id, AttributeValueRequestDto $dto): void
    {
        $attributeValue = $this->attributeValueRepository->findById($id);
        $attributeValue->setTitle($dto->title)
            ->setAttribute(
                $this->em->getReference(Attribute::class, $dto->attributeId)
            );
        $this->em->flush();
    }

    public function list(AttributeValueQueryDto $dto): ListResponse
    {
        $data = $this->attributeValueRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) use ($dto) {
            $entity = $dto->withAttribute
                ? AttributeValueDto::fromEntityFull($entity)
                : AttributeValueDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id): AttributeValueDto
    {
        return AttributeValueDto::fromEntityFull(
            $this->attributeValueRepository->findById($id)
        );
    }

    public function delete(int $id): void
    {
        $attributeValue = $this->attributeValueRepository->find($id);
        $this->em->remove($attributeValue);
        $this->em->flush();
    }
}
