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
    ) {
    }

    public function __invoke(int $id, OnboardingRequestDto $dto): void
    {
        $onboarding = $this->em->find(Onboarding::class, $id);
        $onboarding
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setOrder($dto->order)
            ->setIsActive($dto->isActive);

        if ($dto->image !== $onboarding->getImage()) {
            $file = $this
                ->em
                ->getRepository(File::class)
                ->findOneBy(['path' => $dto->image, 'targetClass' => null, 'targetId' => null]);
            $file->setTargetId($id)->setTargetClass('onboarding');
            $oldFile = $this
                ->em
                ->getRepository(File::class)
                ->findOneBy(['path' => $onboarding->getImage(), 'targetClass' => 'onboarding', 'targetId' => $id]);
            if ($oldFile) {
                $this->em->remove($oldFile);
            }
        }
        $this->em->flush();
    }
}
