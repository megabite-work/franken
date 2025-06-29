<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Staff\AcceptAction;
use App\Action\Staff\CreateModeratorAction;
use App\Action\Staff\DeleteStaffAction;
use App\Action\Staff\GetAllModerationsAction;
use App\Action\Staff\GetAllModeratorsAction;
use App\Action\Staff\GetStaffByIdAction;
use App\Action\Staff\RejectAction;
use App\Action\Staff\UpdateModeratorAction;
use App\Controller\AbstractController;
use App\Dto\Announcement\AnnouncementDto;
use App\Dto\Partner\PartnerServiceRequestItemDto;
use App\Dto\Response\ErrorResponse;
use App\Dto\Staff\AcceptRequestDto;
use App\Dto\Staff\ModerationsQueryDto;
use App\Dto\Staff\RejectRequestDto;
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
#[OA\Tag(name: 'Moderator')]
#[IsGranted('ROLE_MODERATOR')]
class ModeratorController extends AbstractController
{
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
    public function getAllModerations(
        int $id,
        GetAllModerationsAction $action,
        #[MapQueryString] ModerationsQueryDto $dto,
    ): JsonResponse {
        $this->existsValidate($id, Staff::class);

        return $this->indexResponse($action($id, $dto));
    }

    #[Route(path: "/reject", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Reject',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: RejectRequestDto::class)
            ),
            description: 'Reject data.',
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
    public function reject(#[MapRequestPayload] RejectRequestDto $dto, RejectAction $action): JsonResponse
    {
        $action($dto, $this->getUser());

        return $this->emptyResponse();
    }

    #[Route(path: "/accept", methods: ['PATCH'])]
    #[OA\Patch(
        summary: 'Reject',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: AcceptRequestDto::class)
            ),
            description: 'Reject data.',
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
    public function accept(#[MapRequestPayload] AcceptRequestDto $dto, AcceptAction $action): JsonResponse
    {
        $action($dto, $this->getUser());

        return $this->emptyResponse();
    }
}
