<?php

declare(strict_types=1);

namespace App\Controller\API\Authorization;

use App\Action\Authorization\CheckOtpAction;
use App\Action\Authorization\MeAction;
use App\Action\Authorization\RegisterAction;
use App\Action\Authorization\ResetPasswordAction;
use App\Action\Authorization\SendOtpAction;
use App\Action\Authorization\SetPincodeAction;
use App\Controller\AbstractController;
use App\Dto\Auth\PhoneVerifyDto;
use App\Dto\Auth\PincodeDto;
use App\Dto\Auth\RegisterDto;
use App\Dto\Auth\ResetPasswordDto;
use App\Dto\Response\ErrorResponse;
use App\Dto\User\UserDto;
use Lexik\Bundle\JWTAuthenticationBundle\Security\Http\Authentication\AuthenticationSuccessHandler;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use OpenApi\Attributes\Tag;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/api/auth', format: 'json')]
#[Tag(name: 'Authorization')]
class AuthController extends AbstractController
{
    #[Route(path: '/verify-code', methods: ['POST'])]
    #[OA\Post(
        summary: 'Send verify code',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: PhoneVerifyDto::class, groups: ['verify'])),
            description: 'Phone number',
            required: true
        ),
        responses: [
            new OA\Response(
                response: 200,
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
    public function sendOtp(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['verify']],
            validationGroups: ['verify']
        )] PhoneVerifyDto $dto,
        SendOtpAction $action,
    ): JsonResponse {
        $action($dto);

        return $this->emptyResponse(Response::HTTP_OK);
    }

    #[Route(path: '/verify-check', methods: ['POST'])]
    #[OA\Post(
        summary: 'Check verify code',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: PhoneVerifyDto::class, groups: ['check'])),
            description: 'Phone number and verify code.',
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
                                ),
                            ]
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
    public function checkVerifyCode(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['check']],
            validationGroups: ['check']
        )] PhoneVerifyDto $dto,
        CheckOtpAction $action,
    ): JsonResponse {
        return $this->successResponse(['success' => $action($dto)]);
    }

    #[Route(path: '/register', methods: ['POST'])]
    #[OA\Post(
        summary: 'Register',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: RegisterDto::class, groups: ['register'])),
            description: 'Register data.',
            required: true
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    ref: new Model(type: UserDto::class),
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
    public function register(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['register']],
            validationGroups: ['register']
        )] RegisterDto $dto,
        RegisterAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto), Response::HTTP_CREATED);
    }

    #[Route(path: '/pincode', methods: ['POST'])]
    #[OA\Post(
        summary: 'Set pincode',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: PincodeDto::class)),
            description: 'Pincode data.',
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
                            property: 'token',
                            type: 'string',
                            example: 'token',
                        ),
                        new OA\Property(
                            property: 'refresh_token',
                            type: 'string',
                            example: 'refresh_token',
                        ),
                    ]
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
    #[Security(name: null)]
    public function pincode(#[MapRequestPayload] PincodeDto $dto, SetPincodeAction $action, AuthenticationSuccessHandler $handler): JsonResponse
    {
        $user = $action($dto);

        return $handler->handleAuthenticationSuccess($user);
    }

    #[Route(path: '/forgot', methods: ['POST'])]
    #[OA\Post(
        summary: 'Forgot password',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: PhoneVerifyDto::class, groups: ['forgot'])),
            description: 'Phone number',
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
    #[Security(name: null)]
    public function forgot(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['forgot']],
            validationGroups: ['forgot']
        )] PhoneVerifyDto $dto,
        SendOtpAction $action,
    ): JsonResponse {
        $action($dto);

        return $this->emptyResponse();
    }

    #[Route(path: '/reset-password', methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Reset password',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: ResetPasswordDto::class)),
            description: 'Reset password data.',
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
    #[Security(name: null)]
    public function resetPassword(
        #[MapRequestPayload] ResetPasswordDto $dto,
        ResetPasswordAction $action,
    ): JsonResponse {
        $action($dto);

        return $this->emptyResponse();
    }

    #[Route(path: '/me', methods: ['GET'])]
    #[OA\Get(
        summary: 'Fetch user by token. If user not found, return null.',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Fetch user by token. If user not found, return null.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            ref: new Model(type: UserDto::class),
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
    public function me(MeAction $action): JsonResponse
    {
        return $this->successResponse(
            null !== $this->getUser()
                ? $action($this->getUser())
                : []
        );
    }
}
