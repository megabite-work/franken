<?php

declare(strict_types=1);

namespace App\Action\Tariff;

use App\Dto\Tariff\TariffDto;
use App\Dto\Tariff\TariffRequestDto;
use App\Entity\Tariff;
use App\Exception\ErrorException;
use Doctrine\ORM\EntityManagerInterface;

final class CreateTariffAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(TariffRequestDto $dto): TariffDto
    {
        $tariff = match ($dto->type) {
            Tariff::TYPE_BASE => $this->createBaseTariff($dto),
            Tariff::TYPE_VIEW => $this->createViewTariff($dto),
            Tariff::TYPE_POST, Tariff::TYPE_TOP => $this->createPostAndTopTariff($dto),
            default => throw new ErrorException('Tariff', 'Invalid tariff type'),
        };
        $this->em->persist($tariff);
        $this->em->flush();

        return TariffDto::fromEntity($tariff);
    }

    private function createBaseTariff(TariffRequestDto $dto): Tariff
    {
        return (new Tariff())
            ->setTitle($dto->title)
            ->setLimit($dto->limit)
            ->setPrice($dto->price)
            ->setSale($dto->sale)
            ->setBillingCycle($dto->billingCycle)
            ->setType($dto->type)
            ->setExpiresAt($dto->expiresAt);
    }

    private function createViewTariff(TariffRequestDto $dto): Tariff
    {
        return (new Tariff())
            ->setPrice($dto->price)
            ->setType($dto->type)
            ->setSale($dto->sale);
    }

    private function createPostAndTopTariff(TariffRequestDto $dto): Tariff
    {
        return (new Tariff())
            ->setLimit($dto->limit)
            ->setPrice($dto->price)
            ->setSale($dto->sale)
            ->setBillingCycle($dto->billingCycle)
            ->setType($dto->type)
            ->setExpiresAt($dto->expiresAt);
    }
}
