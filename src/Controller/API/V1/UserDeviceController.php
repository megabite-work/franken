<?php

namespace App\Controller\API\V1;

use App\Action\UserDevice\CreateUserDeviceAction;
use App\Action\UserDevice\DeleteUserDeviceAction;
use App\Action\UserDevice\GetAllUserDevicesAction;
use App\Action\UserDevice\UpdateUserDeviceLastActiveDateAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserDevice\UserDeviceDto;
use App\Dto\UserDevice\UserDeviceQueryDto;
use App\Dto\UserDevice\UserDeviceRequestDto;
use App\Entity\UserDevice;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/devices', format: 'json')]
#[OA\Tag(name: 'Device')]
class UserDeviceController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    #[OA\Get(
        summary: 'Get User devices.',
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
                                type: 'object',
                                ref: new Model(type: UserDeviceDto::class)
                            )
                        ),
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
    public function list(#[MapQueryString] UserDeviceQueryDto $dto, GetAllUserDevicesAction $action): JsonResponse
    {
        return $this->successResponse($action($dto));
    }

    #[Route('', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create User device.',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: UserDeviceRequestDto::class)),
            description: 'User device data.',
            required: true
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            ref: new Model(type: UserDeviceDto::class)
                        ),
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
    public function create(
        #[MapRequestPayload] UserDeviceRequestDto $dto,
        CreateUserDeviceAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto), Response::HTTP_CREATED);
    }

    #[Route('/{deviceToken}', methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update user device last activity.',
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
    public function update(string $deviceToken, UpdateUserDeviceLastActiveDateAction $action): JsonResponse
    {
        $this->existsValidate($deviceToken, UserDevice::class, 'deviceToken');
        $action($deviceToken);

        return $this->emptyResponse();
    }

    #[Route('/{id<\d+>}', methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete user device.',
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
    public function delete(int $id, DeleteUserDeviceAction $action): JsonResponse
    {
        $this->existsValidate($id, UserDevice::class);
        $action($id);

        return $this->emptyResponse();
    }
}
