<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AbstractController;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementQueryDto;
use App\Dto\RealEstateAnnouncement\RealEstateAnnouncementUpdateStatusDto;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementDto;
use App\Dto\UserCarAnnouncement\UserCarAnnouncementQueryDto;
use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use App\Manager\RealEstateAnnouncementManager;
use App\Manager\UserCarAnnouncementManager;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: "/announcements", format: 'json')]
#[OA\Tag(name: 'Admin Announcements')]
class AnnouncementController extends AbstractController
{
    public function __construct(
        private RealEstateAnnouncementManager $realEstateAnnouncementManager,
        private UserCarAnnouncementManager $userCarAnnouncementManager,
        private EntityManagerInterface $em,
        ValidatorInterface $validator
    ) {
        $this->validator = $validator;
    }

    #[Route(path: "/real-estates", methods: ["GET"])]
    #[OA\Get(
        summary: 'List of real estate announcements',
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
                                ref: new Model(type: RealEstateAnnouncementDto::class, groups: ['admin']),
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
    public function listRealEstates(
        #[MapQueryString(serializationContext: ['groups' => ['admin']], validationGroups: ['admin'])] RealEstateAnnouncementQueryDto $dto
    ): JsonResponse {
        return $this->indexResponse($this->realEstateAnnouncementManager->list($dto));
    }
    #[Route(path: "/user-cars", methods: ["GET"])]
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
    public function listUserCars(
        #[MapQueryString(serializationContext: ['groups' => ['admin']], validationGroups: ['admin'])] UserCarAnnouncementQueryDto $dto
    ): JsonResponse {
        return $this->indexResponse($this->userCarAnnouncementManager->list($dto));
    }

    #[Route(path: "/{id<\d+>}/real-estates", methods: ["GET"])]
    #[OA\Get(
        summary: 'Get real estate announcement',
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
                            ref: new Model(type: RealEstateAnnouncementDto::class, groups: ['admin']),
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
    public function showRealEstate(int $id): JsonResponse
    {
        $this->existsValidate($id, RealEstateAnnouncement::class);

        return $this->successResponse($this->realEstateAnnouncementManager->show($id, $this->getUser()));
    }

    #[Route(path: "/{id<\d+>}/user-cars", methods: ["GET"])]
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
                            ref: new Model(type: UserCarAnnouncementDto::class, groups: ['admin']),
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
    public function showUserCar(int $id): JsonResponse
    {
        $this->existsValidate($id, UserCarAnnouncement::class);

        return $this->successResponse($this->userCarAnnouncementManager->show($id, $this->getUser()));
    }

    #[Route(path: "/real-estates/{id<\d+>}/status", methods: ["PATCH"])]
    #[OA\Patch(
        summary: 'Update real estate announcement',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: RealEstateAnnouncementUpdateStatusDto::class, groups: ['admin'])
            ),
            description: "Real estate announcement data.",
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
    public function updateStatus(
        #[MapRequestPayload(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )]
        RealEstateAnnouncementUpdateStatusDto $dto,
        int $id
    ): JsonResponse {
        $this->existsValidate($id, RealEstateAnnouncement::class);
        $this->realEstateAnnouncementManager->updateStatus($id, $dto);
        $this->em->flush();

        return $this->emptyResponse();
    }
}
