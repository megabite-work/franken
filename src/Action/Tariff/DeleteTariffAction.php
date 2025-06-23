<?php

declare(strict_types=1);

namespace App\Action\Tariff;

use App\Entity\Tariff;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteTariffAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $tariff = $this->em->find(Tariff::class, $id);
        $this->em->remove($tariff);
        $this->em->flush();
    }
}
