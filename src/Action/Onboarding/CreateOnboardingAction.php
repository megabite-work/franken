<?php

declare(strict_types=1);

namespace App\Action\Onboarding;

use App\Dto\Onboarding\OnboardingDto;
use App\Dto\Onboarding\OnboardingRequestDto;
use App\Entity\Onboarding;
use Doctrine\ORM\EntityManagerInterface;

final class CreateOnboardingAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(OnboardingRequestDto $dto): OnboardingDto
    {
        $Onboarding = (new Onboarding())
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setOrder($dto->order)
            ->setIsActive($dto->isActive);
        $this->em->persist($Onboarding);
        $this->em->flush();

        return OnboardingDto::fromEntity($Onboarding);
    }
}
