<?php

declare(strict_types=1);

namespace App\Action\Tariff;

use App\Dto\Tariff\TariffRequestDto;
use App\Entity\Tariff;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateTariffAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id, TariffRequestDto $dto): void
    {
        $tariff = $this->em->getRepository(Tariff::class)->find($id);
        $tariff->setTitle($dto->title)
            ->setLimit($dto->limit)
            ->setPrice($dto->price)
            ->setSale($dto->sale)
            ->setBillingCycle($dto->billingCycle)
            ->setType($dto->type)
            ->setExpiresAt($dto->expiresAt)
            ->setIsActive($dto->isActive);
        $this->em->flush();
    }
}
