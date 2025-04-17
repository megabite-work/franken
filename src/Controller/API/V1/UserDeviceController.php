<?php

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Dto\UserDevice\UserDeviceDto;
use App\Dto\UserDevice\UserDeviceQueryDto;
use App\Dto\UserDevice\UserDeviceRequestDto;
use App\Manager\UserDeviceManager;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/devices', format: 'json')]
#[OA\Tag(name: 'Device')]
class UserDeviceController extends AbstractController
{
    public function __construct(
        private UserDeviceManager $userDeviceManager,
        private EntityManagerInterface $em,
        ValidatorInterface $validator
    ) {
        $this->validator = $validator;
    }

    #[Route('', methods: ['GET'])]
    #[OA\Get(
        summary: 'Get User devices.',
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
                                type: 'object',
                                ref: new Model(type: UserDeviceDto::class)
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
    public function list(#[MapQueryString] UserDeviceQueryDto $dto): JsonResponse
    {
        $userDevices = $this->userDeviceManager->list($dto);

        return $this->successResponse($userDevices);
    }

    #[Route('', methods: ['POST'])]
    #[OA\Post(
        summary: 'Create User device.',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: new Model(type: UserDeviceRequestDto::class)),
            description: "User device data.",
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
    public function create(#[MapRequestPayload] UserDeviceRequestDto $dto)
    {
        $this->userDeviceManager->create($dto, $this->getUser());
        $this->em->flush();

        return $this->emptyResponse();
    }

    #[Route('/{id<\d+>}', methods: ['DELETE'])]
    #[OA\Delete(
        summary: 'Delete user device.',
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
    public function delete(int $id)
    {
        $this->existsValidate($id, 'App\Entity\UserDevice');
        $this->userDeviceManager->delete($id);
        $this->em->flush();

        return $this->emptyResponse();
    }
}
