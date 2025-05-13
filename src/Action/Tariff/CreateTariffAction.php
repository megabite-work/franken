<?php

declare(strict_types=1);

namespace App\Action\Tariff;

use App\Dto\Tariff\TariffDto;
use App\Dto\Tariff\TariffRequestDto;
use App\Entity\Tariff;
use Doctrine\ORM\EntityManagerInterface;

final class CreateTariffAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(TariffRequestDto $dto): TariffDto
    {
        $tariff = (new Tariff())
            ->setTitle($dto->title)
            ->setLimit($dto->limit)
            ->setPrice($dto->price)
            ->setSale($dto->sale)
            ->setBillingCycle($dto->billingCycle)
            ->setType($dto->type)
            ->setExpiresAt($dto->expiresAt)
            ->setIsActive($dto->isActive);
        $this->em->persist($tariff);
        $this->em->flush();

        return TariffDto::fromEntity($tariff);
    }
}
