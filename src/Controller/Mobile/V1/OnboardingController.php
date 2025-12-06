<?php

declare(strict_types=1);

namespace App\Controller\Mobile\V1;

use App\Controller\Mobile\AbstractMobileController;
use App\Message\Query\V1\Onboarding\GetActiveOnboardingQuery;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/onboardings', name: 'onboardings_', format: 'json', utf8: true)]
final class OnboardingController extends AbstractMobileController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(MessageBusInterface $queryBus): JsonResponse {
        $result = $queryBus->dispatch(new GetActiveOnboardingQuery())
            ->last(HandledStamp::class)
            ->getResult();

        return $this->successResponse($result, Response::HTTP_CREATED);
    }
}
