<?php

declare(strict_types=1);

namespace App\Action\Partner;

use App\Entity\Staff;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteStaffAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $staff = $this->em->find(Staff::class, $id);
        $this->em->remove($staff);
        $this->em->flush();
    }
}
