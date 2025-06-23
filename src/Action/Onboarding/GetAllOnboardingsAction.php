<?php

declare(strict_types=1);

namespace App\Action\Onboarding;

use App\Dto\Onboarding\OnboardingDto;
use App\Dto\Response\ListResponse;
use App\Repository\OnboardingRepository;

final class GetAllOnboardingsAction
{
    public function __construct(
        private OnboardingRepository $repo,
    ) {
    }

    public function __invoke(): ListResponse
    {
        $data = $this->repo->findAll();

        \array_walk_recursive($data, function (&$entity) {
            $entity = OnboardingDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }
}
