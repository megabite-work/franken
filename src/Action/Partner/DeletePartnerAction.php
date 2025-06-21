<?php

declare(strict_types=1);

namespace App\Action\Partner;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class DeletePartnerAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id): void
    {
        $partner = $this->em->find(User::class, $id);
        $this->em->remove($partner);
        $this->em->flush();
    }
}
