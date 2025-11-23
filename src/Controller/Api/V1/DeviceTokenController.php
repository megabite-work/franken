<?php

declare(strict_types=1);

namespace App\Controller\Api\V1;

use App\Controller\Api\AbstractController;
use App\Dto\Api\V1\DeviceToken\CreateDeviceTokenDto;
use App\Message\Command\V1\DeviceToken\CreateDeviceTokenCommand;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/device-tokens', name: 'device_tokens_', format: 'json', utf8: true)]
final class DeviceTokenController extends AbstractController
{
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(
        #[MapRequestPayload] CreateDeviceTokenDto $dto,
        MessageBusInterface $commandBus
    ): JsonResponse {
        $result = $commandBus->dispatch(CreateDeviceTokenCommand::fromDto($dto))
            ->last(HandledStamp::class)
            ->getResult();

        return $this->successResponse($result, Response::HTTP_CREATED);
    }
}
