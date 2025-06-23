<?php

declare(strict_types=1);

namespace App\Action\Onboarding;

use App\Entity\Onboarding;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteOnboardingAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(int $id): void
    {
        $onboarding = $this->em->find(Onboarding::class, $id);
        $this->em->remove($onboarding);
        $this->em->flush();
    }
}
