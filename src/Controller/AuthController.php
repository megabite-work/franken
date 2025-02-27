<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\Auth\PhoneVerifyDto;
use App\Dto\Auth\PincodeDto;
use App\Dto\Auth\RegisterDto;
use App\Dto\Auth\ResetPasswordDto;
use App\Service\AuthService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use OpenApi\Attributes\Tag;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/api/auth", format: 'json')]
#[Tag(name: 'Authorization')]
class AuthController extends AbstractController
{
    public function __construct(
        private AuthService $authService
    ) {}

    #[Route(path: "/verify-code", methods: ["POST"])]
    #[OA\Post(
        summary: 'Send verify code',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: PhoneVerifyDto::class, groups: ['verify_code'])),
            description: "Phone number",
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
    #[Security(name: null)]
    public function verifyCode(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['verify_code']],
            validationGroups: ['verify_code']
        )] PhoneVerifyDto $dto
    ): JsonResponse {
        $this->authService->sendVerifyCode($dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/verify-check", methods: ["POST"])]
    #[OA\Post(
        summary: 'Check verify code',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: PhoneVerifyDto::class, groups: ['check_code'])),
            description: "Phone number and verify code.",
            required: true
        ),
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
                            properties: [
                                new OA\Property(
                                    property: 'success',
                                    type: 'boolean',
                                    example: true,
                                    description: 'Whether the check is successful.',
                                )
                            ]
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
    #[Security(name: null)]
    public function checkVerifyCode(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['check_code']],
            validationGroups: ['check_code']
        )] PhoneVerifyDto $dto
    ): JsonResponse {
        $success = $this->authService->checkVerifyCode($dto);

        return $this->successResponse(compact('success'));
    }

    #[Route(path: "/register", methods: ["POST"])]
    #[OA\Post(
        summary: 'Register',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: RegisterDto::class)),
            description: "Register data.",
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
    #[Security(name: null)]
    public function register(#[MapRequestPayload] RegisterDto $dto): JsonResponse
    {
        $this->authService->register($dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/pincode", methods: ["POST"])]
    #[OA\Post(
        summary: 'Set pincode',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: PincodeDto::class)),
            description: "Pincode data.",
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
    #[Security(name: null)]
    public function pincode(#[MapRequestPayload] PincodeDto $dto): JsonResponse
    {
        $this->authService->setPincode($dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/forgot", methods: ["POST"])]
    #[OA\Post(
        summary: 'Forgot password',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: PhoneVerifyDto::class, groups: ['forgot'])),
            description: "Phone number",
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
    #[Security(name: null)]
    public function forgot(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['forgot']],
            validationGroups: ['forgot']
        )] PhoneVerifyDto $dto
    ): JsonResponse {
        $this->authService->sendVerifyCode($dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/reset-password", methods: ["PATCH"])]
    #[OA\Post(
        summary: 'Reset password',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: ResetPasswordDto::class)),
            description: "Reset password data.",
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
    #[Security(name: null)]
    public function resetPassword(#[MapRequestPayload] ResetPasswordDto $dto): JsonResponse
    {
        $this->authService->resetPasssword($dto);

        return $this->emptyResponse();
    }
}
