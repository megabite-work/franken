<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\UserActivity\TrackUserActivityAction;
use App\Action\UserAnnouncementAccess\GetUserAnnouncementAccessByUserIdAction;
use App\Action\User\GetUserTariffsAction;
use App\Action\User\SynchronizeUserRealEstateAndCarsAction;
use App\Controller\AbstractController;
use App\Dto\RealEstate\RealEstateDto;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserAnnouncementAccess\UserAnnouncementAccessDto;
use App\Dto\UserTariff\UserTariffDto;
use App\Entity\User;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/users", format: 'json')]
#[OA\Tag(name: 'User')]
class UserController extends AbstractController
{
    #[Route(path: "/activity", methods: ["POST"])]
    #[OA\Post(
        summary: 'User activity',
        responses: [
            new OA\Response(
                response: 204,
                description: 'Successfully.',
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function activity(TrackUserActivityAction $action): JsonResponse
    {
        $action($this->getUser());

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}/buyed-announcements", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of buyed announcements for user',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: new Model(type: UserAnnouncementAccessDto::class),
                            )
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function buyedAnnouncements(int $id, GetUserAnnouncementAccessByUserIdAction $action): JsonResponse
    {
        $this->existsValidate($id, User::class);

        return $this->indexResponse($action($id));
    }

    #[Route(path: "/tariffs", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of buyed tariffs for user',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: new Model(type: UserTariffDto::class),
                            )
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function userTariffs(GetUserTariffsAction $action): JsonResponse
    {
        return $this->successResponse($action($this->getUser()));
    }

    #[Route(path: "/fetch", methods: ["POST"])]
    #[OA\Get(
        summary: 'Synchronize real estate and user cars',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: new Model(type: RealEstateDto::class),
                            )
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    ref: new Model(type: ErrorResponse::class),
                )
            ),
        ]
    )]
    public function fetch(SynchronizeUserRealEstateAndCarsAction $action): JsonResponse
    {
        return $this->successResponse($action($this->getUser()));
    }
}
