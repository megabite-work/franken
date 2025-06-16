<?php

declare(strict_types=1);

namespace App\Action\Onboarding;

use App\Dto\Onboarding\OnboardingRequestDto;
use App\Entity\File;
use App\Entity\Onboarding;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateOnboardingAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id, OnboardingRequestDto $dto): void
    {
        $this->em->find(Onboarding::class, $id)
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setOrder($dto->order)
            ->setIsActive($dto->isActive);
        $file = $this->em->getRepository(File::class)->findOneBy(['path' => $dto->image]);
        $file->setTargetId($id)
            ->setTargetClass('onboarding');
        $this->em->flush();
    }
}
