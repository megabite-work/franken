<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\Identification\IdentificationDto;
use App\Dto\Identification\IdentificationRequestDto;
use App\Dto\Response\ErrorResponse;
use App\Service\MyID\IdentificationService;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/identifications', format: 'json')]
#[OA\Tag(name: 'Identification')]
class IdentificationController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private IdentificationService $identificationService
    ) {}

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
    public function create(Request $request): JsonResponse
    {
        $data = $this->identificationService->create($request->getClientIp());
        $this->em->flush();

        return $this->successResponse($data);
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
        #[MapRequestPayload(serializationContext: ['groups' => ['identification']], validationGroups: ['identification'])] IdentificationRequestDto $dto,
        Request $request
    ): JsonResponse {
        $this->identificationService->identification($dto, $request->getClientIp(), $this->getUser());

        return $this->emptyResponse(Response::HTTP_OK);
    }
}
