<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\Service\ServiceDto;
use App\Dto\Service\ServiceQueryDto;
use App\Dto\Service\ServiceRequestDto;
use App\Manager\ServiceManager;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: "/services", format: 'json')]
#[OA\Tag(name: 'Admin Service')]
class ServiceController extends AbstractController
{
    public function __construct(
        private ServiceManager $serviceManager,
        private EntityManagerInterface $em,
        ValidatorInterface $validator
    ) {
        $this->validator = $validator;
    }

    #[Route(path: "", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of services',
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
                                ref: new Model(type: ServiceDto::class),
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
    public function list(#[MapQueryString] ServiceQueryDto $dto): JsonResponse
    {
        return $this->indexResponse($this->serviceManager->list($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get Service',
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
                            ref: new Model(type: ServiceDto::class),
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
    public function show(int $id): JsonResponse
    {
        $this->existsValidate($id, 'App\Entity\Service');

        return $this->successResponse($this->serviceManager->show($id));
    }

    #[Route(path: "", methods: ["POST"])]
    #[OA\Post(
        summary: 'Create Service',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ServiceRequestDto::class, groups: ['create'])
            ),
            description: "Service data.",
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
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] ServiceRequestDto $dto
    ): JsonResponse {
        $this->serviceManager->create($dto);
        $this->em->flush();

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update Service',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: ServiceRequestDto::class, groups: ['update'])
            ),
            description: "Service data.",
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
        ServiceRequestDto $dto,
        int $id
    ): JsonResponse {
        $this->existsValidate($id, 'App\Entity\Service');
        $this->serviceManager->update($id, $dto);
        $this->em->flush();

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ["DELETE"])]
    #[OA\Delete(
        summary: 'Delete Service',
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
    public function delete(int $id): JsonResponse
    {
        $this->existsValidate($id, 'App\Entity\Service');
        $this->serviceManager->delete($id);
        $this->em->flush();

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}/restore", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Restore soft deleted service',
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
    public function restore(int $id): JsonResponse
    {
        $this->em->getFilters()->disable('softdeleteable');
        $this->existsValidate($id, 'App\Entity\Service');
        $this->serviceManager->restore($id);
        $this->em->flush();

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}/sync", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Sync categories with service',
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
    public function sync(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['sync']],
            validationGroups: ['sync']
        )]
        ServiceRequestDto $dto,
        int $id
    ): JsonResponse {
        $this->existsValidate($id, 'App\Entity\Service');
        $this->serviceManager->sync($id, $dto);
        $this->em->flush();

        return $this->emptyResponse();
    }
}
