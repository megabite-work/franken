<?php

declare(strict_types=1);

namespace App\Action\Bonus;

use App\Entity\Bonus;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteBonusAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $bonus = $this->em->find(Bonus::class, $id);
        $this->em->remove($bonus);
        $this->em->flush();
    }
}
