<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\Identification\GetIdentificationByUserAction;
use App\Action\Identification\InitializeIdentificationAction;
use App\Action\Identification\UploadSignatureAction;
use App\Action\Identification\UserIdentificationAction;
use App\Controller\AbstractController;
use App\Dto\Identification\IdentificationDto;
use App\Dto\Identification\IdentificationRequestDto;
use App\Dto\Identification\UploadSignatureDto;
use App\Dto\Response\ErrorResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/identifications', format: 'json')]
#[OA\Tag(name: 'Identification')]
class IdentificationController extends AbstractController
{
    #[Route('', methods: ['POST'])]
    #[OA\Post(
        summary: 'Initialization of identification',
        description: 'Initialization of identification',
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    ref: new Model(type: IdentificationDto::class, groups: ['identification']),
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
    public function create(Request $request, InitializeIdentificationAction $action): JsonResponse
    {
        return $this->successResponse($action($request->getClientIp()));
    }

    #[Route(path: '/identification', methods: ['POST'])]
    #[OA\Post(
        summary: 'Identification',
        description: 'Identification',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: IdentificationRequestDto::class, groups: ['identification']),
            ),
            required: true,
            description: 'Identification request',
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    ref: new Model(type: IdentificationDto::class, groups: ['index']),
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
    public function identification(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['identification']],
            validationGroups: ['identification']
        )] IdentificationRequestDto $dto,
        UserIdentificationAction $action,
        Request $request,
    ): JsonResponse {
        return $this->successResponse($action($dto, $request->getClientIp(), $this->getUser()));
    }

    #[Route(path: '/signature', methods: ['POST'])]
    #[OA\Post(
        summary: 'Upload signature',
        description: 'Upload signature',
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
    public function uploadSignature(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['signature']],
            validationGroups: ['signature']
        )] UploadSignatureDto $dto,
        UploadSignatureAction $action,
    ): JsonResponse {
        $action($dto, $this->getUser());

        return $this->emptyResponse();
    }

    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'Get identification by authentication user',
        description: 'Get identification by authentication user',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successfully.',
                content: new OA\JsonContent(
                    ref: new Model(type: IdentificationDto::class, groups: ['index']),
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
    public function getIdentificationByUser(GetIdentificationByUserAction $action): JsonResponse
    {
        return $this->successResponse($action($this->getUser()));
    }
}
