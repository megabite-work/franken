<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\Base\ListResponseDto;
use App\Dto\Tariff\TariffDto;
use App\Dto\Tariff\TariffQueryDto;
use App\Dto\Tariff\TariffRequestDto;
use App\Entity\Tariff;
use App\Repository\TariffRepository;
use Doctrine\ORM\EntityManagerInterface;

final class TariffService
{
    public function __construct(
        private EntityManagerInterface $em,
        private TariffRepository $tariffRepository
    ) {}

    public function create(TariffRequestDto $dto): void
    {
        $tariff = (new Tariff())
            ->setTitle($dto->title)
            ->setLimit($dto->limit)
            ->setPrice($dto->price)
            ->setSale($dto->sale)
            ->setBillingCycle($dto->billingCycle)
            ->setExpiresAt($dto->expiresAt);
        $this->em->persist($tariff);
        $this->em->flush();
    }

    public function update(int $id, TariffRequestDto $dto): void
    {
        $tariff = $this->tariffRepository->find($id);
        $tariff->setTitle($dto->title)
            ->setLimit($dto->limit)
            ->setPrice($dto->price)
            ->setSale($dto->sale)
            ->setBillingCycle($dto->billingCycle)
            ->setExpiresAt($dto->expiresAt);
        $this->em->flush();
    }

    public function list(TariffQueryDto $dto): ListResponseDto
    {
        $data = $this->tariffRepository->findAllByQuery($dto);

        \array_walk_recursive($data, function (&$entity) {
            $entity = TariffDto::fromEntity($entity);
        });

        return new ListResponseDto($data);
    }

    public function show(int $id): TariffDto
    {
        return TariffDto::fromEntity(
            $this->tariffRepository->find($id)
        );
    }

    public function delete(int $id): void
    {
        $tariff = $this->tariffRepository->find($id);
        $this->em->remove($tariff);
        $this->em->flush();
    }
}
