<?php

declare(strict_types=1);

namespace App\Controller\Mobile\V1;

use App\Controller\Mobile\AbstractMobileController;
use App\Message\Query\V1\Main\GetMainPageQuery;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/', name: 'main_', format: 'json', utf8: true)]
final class MainController extends AbstractMobileController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(MessageBusInterface $queryBus): JsonResponse
    {
        $result = $queryBus->dispatch(new GetMainPageQuery())
            ->last(HandledStamp::class)
            ->getResult();

        return $this->successResponse($result);
    }
}
