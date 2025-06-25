<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Staff\CreateModeratorAction;
use App\Action\Staff\DeleteStaffAction;
use App\Action\Staff\GetAllModerationsAction;
use App\Action\Staff\GetAllModeratorsAction;
use App\Action\Staff\GetStaffByIdAction;
use App\Action\Staff\UpdateModeratorAction;
use App\Controller\AbstractController;
use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Partner\PartnerServiceRequestItemDto;
use App\Dto\Response\ErrorResponse;
use App\Dto\Staff\ModerationsQueryDto;
use App\Dto\Staff\StaffDto;
use App\Dto\Staff\StaffQueryDto;
use App\Dto\Staff\StaffRequestDto;
use App\Entity\Staff;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/moderators', format: 'json')]
#[OA\Tag(name: 'Admin Moderator')]
#[IsGranted('ROLE_ADMIN')]
class ModeratorController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of partners',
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
                                ref: new Model(type: StaffDto::class),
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
    public function list(#[MapQueryString] StaffQueryDto $dto, GetAllModeratorsAction $action): JsonResponse
    {
        return $this->indexResponse($action($dto));
    }

    #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get moderator',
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
                            ref: new Model(type: StaffDto::class),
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
    public function show(int $id, GetStaffByIdAction $action): JsonResponse
    {
        $this->existsValidate($id, Staff::class);

        return $this->successResponse($action($id));
    }

    #[Route(path: "/{id<\d+>}/moderations", methods: ['GET'])]
    #[OA\Get(
        summary: 'Get moderation list',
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
                                oneOf: [
                                    new OA\Schema(ref: new Model(type: AnnouncementDto::class)),
                                    new OA\Schema(ref: new Model(type: PartnerServiceRequestItemDto::class)),
                                ]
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
    public function getPartnerServiceRequestItems(
        int $id,
        GetAllModerationsAction $action,
        #[MapQueryString] ModerationsQueryDto $dto,
    ): JsonResponse {
        $this->existsValidate($id, Staff::class);

        return $this->indexResponse($action($id, $dto));
    }

    #[Route(path: '', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create Moderator',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: StaffRequestDto::class, groups: ['create'])
            ),
            description: 'Moderator data.',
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
                            ref: new Model(type: StaffDto::class),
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
    public function create(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['create']],
            validationGroups: ['create'],
        )] StaffRequestDto $dto,
        CreateModeratorAction $action,
    ): JsonResponse {
        return $this->successResponse($action($dto), Response::HTTP_CREATED);
    }

    #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Update Service',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: StaffRequestDto::class, groups: ['update'])
            ),
            description: 'Service data.',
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
        StaffRequestDto $dto,
        int $id,
        UpdateModeratorAction $action,
    ): JsonResponse {
        $this->existsValidate($id, Staff::class);
        $action($id, $dto);

        return $this->emptyResponse();
    }

    #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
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
    public function delete(int $id, DeleteStaffAction $action): JsonResponse
    {
        $this->existsValidate($id, Staff::class);
        $action($id);

        return $this->emptyResponse();
    }
}
