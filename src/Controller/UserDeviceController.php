<?php

namespace App\Controller;

use App\Dto\UserDevice\CreateUserDeviceDto;
use App\Dto\UserDevice\UserDeviceDto;
use App\Dto\UserDevice\UserDeviceQueryDto;
use App\Service\UserDeviceService;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/devices')]
#[OA\Tag(name: 'Device')]
class UserDeviceController extends AbstractController
{
    public function __construct(
        private UserDeviceService $userDeviceService
    ) {}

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
                        )
                    ]

                )
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'error',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'path',
                                        type: 'string',
                                        example: 'Error path',
                                        description: 'The path of the file that caused the error.'
                                    ),
                                    new OA\Property(
                                        property: 'error',
                                        type: 'string',
                                        example: 'Error message',
                                        description: 'The error message.'
                                    ),
                                ]
                            )
                        )
                    ]

                )
            ),
        ]
    )]
    public function list(#[MapQueryString] UserDeviceQueryDto $dto): JsonResponse
    {
        $userDevices = $this->userDeviceService->list($dto);

        return $this->successResponse($userDevices);
    }

    #[Route('', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create User device.',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: CreateUserDeviceDto::class)),
            description: "User device data.",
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
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'error',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'path',
                                        type: 'string',
                                        example: 'Error path',
                                        description: 'The path of the file that caused the error.'
                                    ),
                                    new OA\Property(
                                        property: 'error',
                                        type: 'string',
                                        example: 'Error message',
                                        description: 'The error message.'
                                    ),
                                ]
                            )
                        )
                    ]

                )
            ),
        ]
    )]
    public function create(#[MapRequestPayload] CreateUserDeviceDto $dto)
    {
        $this->userDeviceService->create($dto, $this->getUser());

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
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'error',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'path',
                                        type: 'string',
                                        example: 'Error path',
                                        description: 'The path of the file that caused the error.'
                                    ),
                                    new OA\Property(
                                        property: 'error',
                                        type: 'string',
                                        example: 'Error message',
                                        description: 'The error message.'
                                    ),
                                ]
                            )
                        )
                    ]

                )
            ),
        ]
    )]
    public function delete(int $id)
    {
        $this->existsValidate($id, 'App\Entity\UserDevice');
        $this->userDeviceService->delete($id);

        return $this->emptyResponse();
    }
}
