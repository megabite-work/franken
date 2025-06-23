<?php

declare(strict_types=1);

namespace App\Action\Onboarding;

use App\Dto\Onboarding\OnboardingDto;
use App\Repository\OnboardingRepository;

final class GetOnboardingByIdAction
{
    public function __construct(
        private OnboardingRepository $repo,
    ) {
    }

    public function __invoke(int $id): OnboardingDto
    {
        return OnboardingDto::fromEntity(
            $this->repo->find($id)
        );
    }
}
