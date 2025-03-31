<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementRequestDto;
use App\Service\UserCarAnnouncementService;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: "/user-car-announcements", format: 'json')]
#[OA\Tag(name: 'User Car Announcement')]
class UserCarAnnouncementController extends AbstractController
{
    public function __construct(
        private UserCarAnnouncementService $userCarAnnouncementService,
        private EntityManagerInterface $em,
        ValidatorInterface $validator
    ) {
        $this->validator = $validator;
    }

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
        #[MapQueryString(serializationContext: ['groups' => ['client']], validationGroups: ['client'])] UserCarAnnouncementQueryDto $dto
    ): JsonResponse {
        return $this->indexResponse($this->userCarAnnouncementService->list($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get user car announcement',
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
    public function show(int $id): JsonResponse
    {
        $this->existsValidate($id, 'App\Entity\UserCarAnnouncement');

        return $this->successResponse($this->userCarAnnouncementService->show($id));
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
        )] UserCarAnnouncementRequestDto $dto
    ): JsonResponse {
        $this->userCarAnnouncementService->create($dto, $this->getUser());
        $this->em->flush();

        return $this->emptyResponse();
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
        int $id
    ): JsonResponse {
        $this->existsValidate($id, 'App\Entity\UserCarAnnouncement');
        $this->userCarAnnouncementService->update($id, $dto);
        $this->em->flush();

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
    public function delete(int $id): JsonResponse
    {
        $this->existsValidate($id, 'App\Entity\UserCarAnnouncement');
        $this->userCarAnnouncementService->delete($id);
        $this->em->flush();

        return $this->emptyResponse();
    }
}
