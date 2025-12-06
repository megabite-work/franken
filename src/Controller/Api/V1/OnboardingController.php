<?php

declare(strict_types=1);

namespace App\Controller\Api\V1;

use App\Controller\Api\AbstractController;
use App\Message\Query\V1\Onboarding\GetActiveOnboardingQuery;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/onboardings', name: 'onboardings_', format: 'json', utf8: true)]
final class OnboardingController extends AbstractController
{
    #[Route('', name: 'active_onboardings', methods: ['GET'])]
    public function activeOnboardings(MessageBusInterface $queryBus): JsonResponse {
        $result = $queryBus->dispatch(new GetActiveOnboardingQuery())
            ->last(HandledStamp::class)
            ->getResult();

        return $this->successResponse($result, Response::HTTP_CREATED);
    }
}
