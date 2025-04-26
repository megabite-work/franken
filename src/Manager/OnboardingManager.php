<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Onboarding\OnboardingDto;
use App\Dto\Onboarding\OnboardingRequestDto;
use App\Dto\Response\ListResponse;
use App\Entity\Onboarding;
use Doctrine\ORM\EntityManagerInterface;

final class OnboardingManager
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function create(OnboardingRequestDto $dto): void
    {
        $Onboarding = (new Onboarding())
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setOrder($dto->order)
            ->setIsActive($dto->isActive);
        $this->em->persist($Onboarding);
    }

    public function update(int $id, OnboardingRequestDto $dto): void
    {
        $this->em->find(Onboarding::class, $id)
            ->setTitle($dto->title)
            ->setImage($dto->image)
            ->setDescription($dto->description)
            ->setOrder($dto->order)
            ->setIsActive($dto->isActive);
    }

    public function delete(int $id): void
    {
        $onboarding = $this->em->find(Onboarding::class, $id);
        $this->em->remove($onboarding);
    }

    public function list(): ListResponse
    {
        $data = $this->em->getRepository(Onboarding::class)->findAll();

        \array_walk_recursive($data, function (&$entity) {
            $entity = OnboardingDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function show(int $id): OnboardingDto
    {
        return OnboardingDto::fromEntity(
            $this->em->getRepository(Onboarding::class)->find($id)
        );
    }
}
