<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\UserCarAnnouncement\CreateUserCarAnnouncementAction;
use App\Action\UserCarAnnouncement\DeleteUserCarAnnouncementAction;
use App\Action\UserCarAnnouncement\GetAllUserCarAnnouncementsAction;
use App\Action\UserCarAnnouncement\GetUserCarAnnouncementByIdAction;
use App\Action\UserCarAnnouncement\UpdateUserCarAnnouncementAction;
use App\Action\UserCarAnnouncement\ViewContactUserCarAnnouncementAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementRequestDto;
use App\Entity\UserCarAnnouncement;
use App\Entity\UserDevice;
use App\Exception\ErrorException;
use App\Manager\UserCarAnnouncementManager;
use Doctrine\ORM\EntityManagerInterface;
use Kreait\Firebase\Request\CreateUser;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: "/user-car-announcements", format: 'json')]
#[OA\Tag(name: 'User Car Announcement')]
class UserCarAnnouncementController extends AbstractController
{
    #[Route(path: "", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of user car announcements',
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
                                ref: new Model(type: UserCarAnnouncementDto::class, groups: ['admin']),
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
    #[Security(name: null)]
    public function list(
        #[MapQueryString(
            serializationContext: ['groups' => ['client']],
            validationGroups: ['client']
        )] UserCarAnnouncementQueryDto $dto,
        GetAllUserCarAnnouncementsAction $action
    ): JsonResponse {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get user car announcement',
        parameters: [
            new OA\Parameter(
                name: 'Device-Token',
                in: 'header',
                description: 'Device token',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            ref: new Model(type: UserCarAnnouncementDto::class, groups: ['client']),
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
    #[Security(name: null)]
    public function show(int $id, Request $request, GetUserCarAnnouncementByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, UserCarAnnouncement::class);
        $deviceToken = null;

        if ($request->headers->has('Device-Token')) {
            $deviceToken = $request->headers->get('Device-Token');
            $this->existsValidate($deviceToken, UserDevice::class, 'deviceToken');
        }

        return $this->successResponse($action($id, $this->getUser(), $deviceToken));
    }

    #[Route(path: "", methods: ["POST"])]
    #[OA\Post(
        summary: 'Create user car announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UserCarAnnouncementRequestDto::class, groups: ['create'])
            ),
            description: "User car announcement data.",
            required: true
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    ref: new Model(type: UserCarAnnouncementDto::class, groups: ['client'])
                ),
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
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] UserCarAnnouncementRequestDto $dto,
        CreateUserCarAnnouncementAction $action
    ): JsonResponse {
        return $this->successResponse($action($dto, $this->getUser()), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update user car announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: UserCarAnnouncementRequestDto::class, groups: ['update'])
            ),
            description: "User car announcement data.",
            required: true
        ),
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
    public function update(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['update']],
            validationGroups: ['update']
        )]
        UserCarAnnouncementRequestDto $dto,
        int $id,
        UpdateUserCarAnnouncementAction $action
    ): JsonResponse {
        $this->existsValidate($id, UserCarAnnouncement::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["DELETE"])]
    #[OA\Delete(
        summary: 'Delete User car announcement',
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
    public function delete(int $id, DeleteUserCarAnnouncementAction $action): JsonResponse
    {
        $this->existsValidate($id, UserCarAnnouncement::class);
        $action($id);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}/contact", methods: ["POST"])]
    #[OA\Post(
        summary: 'View contact user car announcement',
        parameters: [
            new OA\Parameter(
                name: 'Device-Token',
                in: 'header',
                description: 'Device token',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
        ],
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
    #[Security(name: null)]
    public function contact(int $id, ViewContactUserCarAnnouncementAction $action, Request $request, #[MapQueryParameter] ?bool $fromBalance = false): JsonResponse
    {
        $this->existsValidate($id, UserCarAnnouncement::class);

        if ($this->getUser() === null && $request->headers->has('Device-Token')) {
            $deviceToken = $request->headers->get('Device-Token');
            $this->existsValidate($deviceToken, UserDevice::class, 'deviceToken');
            $action->contactByDeviceToken($id, $deviceToken);
        } else if ($this->getUser() !== null) {
            $action->contact($id, $this->getUser(), $fromBalance);
        } else {
            throw new ErrorException('Announcement', 'User or device token not found');
        }

        return $this->emptyResponse();
    }
}
