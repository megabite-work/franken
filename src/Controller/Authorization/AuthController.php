<?php

declare(strict_types=1);

namespace App\Controller\Authorization;

use App\Controller\AbstractController;
use App\Dto\Auth\PhoneVerifyDto;
use App\Dto\Auth\PincodeDto;
use App\Dto\Auth\RegisterDto;
use App\Dto\Auth\ResetPasswordDto;
use App\Dto\Response\ErrorResponse;
use App\Dto\User\UserDto;
use App\Manager\AuthorizationManager;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use OpenApi\Attributes\Tag;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/api/auth", format: 'json')]
#[Tag(name: 'Authorization')]
class AuthController extends AbstractController
{
    public function __construct(
        private AuthorizationManager $authorizationManager,
        private EntityManagerInterface $em
    ) {}

    #[Route(path: "/verify-code", methods: ["POST"])]
    #[OA\Post(
        summary: 'Send verify code',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: PhoneVerifyDto::class, groups: ['verify'])),
            description: "Phone number",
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
    public function verifyCode(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['verify']],
            validationGroups: ['verify']
        )] PhoneVerifyDto $dto
    ): JsonResponse {
        $this->authorizationManager->sendOtp($dto);
        $this->em->flush();

        return $this->emptyResponse(Response::HTTP_OK);
    }

    #[Route(path: "/verify-check", methods: ["POST"])]
    #[OA\Post(
        summary: 'Check verify code',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: PhoneVerifyDto::class, groups: ['check'])),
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
        )] PhoneVerifyDto $dto
    ): JsonResponse {
        $success = $this->authorizationManager->checkOtp($dto);
        $this->em->flush();

        return $this->successResponse(compact('success'));
    }

    #[Route(path: "/register", methods: ["POST"])]
    #[OA\Post(
        summary: 'Register',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: RegisterDto::class, groups: ['client'])),
            description: "Register data.",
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
    public function register(#[MapRequestPayload(serializationContext: ['groups' => ['client']], validationGroups: ['client'])] RegisterDto $dto): JsonResponse
    {
        $data = $this->authorizationManager->register($dto);
        $this->em->flush();

        return $this->successResponse($data, Response::HTTP_CREATED);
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
    public function pincode(#[MapRequestPayload] PincodeDto $dto): JsonResponse
    {
        $this->authorizationManager->setPincode($dto);
        $this->em->flush();

        return $this->emptyResponse(Response::HTTP_OK);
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
    public function forgot(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['forgot']],
            validationGroups: ['forgot']
        )] PhoneVerifyDto $dto
    ): JsonResponse {
        $this->authorizationManager->sendOtp($dto);
        $this->em->flush();

        return $this->emptyResponse(Response::HTTP_OK);
    }

    #[Route(path: "/reset-password", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Reset password',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: ResetPasswordDto::class)),
            description: "Reset password data.",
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
    public function resetPassword(#[MapRequestPayload] ResetPasswordDto $dto): JsonResponse
    {
        $this->authorizationManager->resetPasssword($dto);
        $this->em->flush();

        return $this->emptyResponse(Response::HTTP_OK);
    }

    #[Route(path: "/me", methods: ["POST"])]
    #[OA\Post(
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
    public function me(): JsonResponse
    {
        return $this->successResponse(
            $this->getUser() !== null
                ? $this->authorizationManager->me($this->getUser()->getId())
                : []
        );
    }
}
