<?php

declare(strict_types=1);

namespace App\Action\Onboarding;

use App\Dto\Onboarding\OnboardingDto;
use App\Dto\Onboarding\OnboardingRequestDto;
use App\Entity\File;
use App\Entity\Onboarding;
use Doctrine\ORM\EntityManagerInterface;

final class CreateOnboardingAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(OnboardingRequestDto $dto): OnboardingDto
    {
        $onboarding = (new Onboarding())
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setOrder($dto->order)
            ->setIsActive($dto->isActive);
        $this->em->persist($onboarding);
        $this->em->flush();

        $file = $this->em->getRepository(File::class)->findOneBy(['path' => $dto->image, 'targetId' => null]);
        $file->setTargetId($onboarding->getId())
            ->setTargetClass('onboarding');
        $this->em->flush();

        return OnboardingDto::fromEntity($onboarding);
    }
}
