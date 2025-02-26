<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\PhoneVerifyDto;
use App\Service\AuthService;
use OpenApi\Attributes\Tag;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/api/auth", format: 'json')]
#[Tag(name:'Authorization')]
class AuthController extends AbstractController
{
    public function __construct(
        private AuthService $authService
    ) {}

    #[Route(path: "/phone-verify", methods: ["POST"])]
    public function phoneVerify(#[MapRequestPayload] PhoneVerifyDto $dto): JsonResponse
    {
        $this->authService->phoneVerify($dto);
        
        return $this->emptyResponse();
    }
}
