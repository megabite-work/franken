<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Action\Bonus\CreateBonusAction;
use App\Action\Bonus\DeleteBonusAction;
use App\Action\Bonus\GetAllBonusesAction;
use App\Action\Bonus\GetBonusByIdAction;
use App\Action\Bonus\UpdateBonusAction;
use App\Action\Bonus\UpdateBonusValuesAction;
use App\Controller\AbstractController;
use App\Dto\Bonus\BonusDto;
use App\Dto\Bonus\BonusRequestDto;
use App\Dto\Bonus\UpdateBonusValueDto;
use App\Dto\Response\ErrorResponse;
use App\Entity\Bonus;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/bonuses', format: 'json')]
#[OA\Tag(name: 'Admin Bonuses')]
class BonusController extends AbstractController
{
    #[Route(path: '', methods: ['GET'])]
    #[OA\Get(
        summary: 'List of bonuses',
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
                                ref: new Model(type: BonusDto::class),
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
    public function list(GetAllBonusesAction $action): JsonResponse
    {
        return $this->indexResponse($action());
    }

    #[Route(path: "/values", methods: ['PATCH'])]
    #[OA\Post(
        summary: 'Update bonus values',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                items: new OA\Items(
                    ref: new Model(type: UpdateBonusValueDto::class)
                )
            ),
            description: 'Bonus data.',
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
    public function updateValue(
        #[MapRequestPayload(type: UpdateBonusValueDto::class)] array $dtos,
        UpdateBonusValuesAction $action,
    ): JsonResponse {
        $action($dtos);
        $this->addFlash('success', 'Bonus value updated');

        return $this->emptyResponse();
    }

    // #[Route(path: "/{id<\d+>}", methods: ['GET'])]
    // #[OA\Get(
    //     summary: 'Get bonus by ID',
    //     responses: [
    //         new OA\Response(
    //             response: 200,
    //             description: 'Successfully.',
    //             content: new OA\JsonContent(
    //                 type: 'object',
    //                 properties: [
    //                     new OA\Property(
    //                         property: 'data',
    //                         type: 'object',
    //                         ref: new Model(type: BonusDto::class),
    //                     ),
    //                 ]
    //             )
    //         ),
    //         new OA\Response(
    //             response: 400,
    //             description: 'Bad request.',
    //             content: new OA\JsonContent(
    //                 ref: new Model(type: ErrorResponse::class),
    //             )
    //         ),
    //     ]
    // )]
    // public function show(int $id, GetBonusByIdAction $action): JsonResponse
    // {
    //     $this->existsValidate($id, Bonus::class);

    //     return $this->successResponse($action($id));
    // }

    // #[Route(path: "/", methods: ['POST'])]
    // #[OA\Post(
    //     summary: 'Create bonus',
    //     requestBody: new OA\RequestBody(
    //         content: new OA\JsonContent(ref: new Model(type: BonusRequestDto::class, groups: ['create'])),
    //         description: 'Bonus data.',
    //         required: true
    //     ),
    //     responses: [
    //         new OA\Response(
    //             response: 204,
    //             description: 'Successfully.',
    //         ),
    //         new OA\Response(
    //             response: 400,
    //             description: 'Bad request.',
    //             content: new OA\JsonContent(
    //                 ref: new Model(type: ErrorResponse::class),
    //             )
    //         ),
    //     ]
    // )]
    // public function create(
    //     #[MapRequestPayload(
    //         serializationContext: ['groups' => ['create']],
    //         validationGroups: ['create']
    //     )] BonusRequestDto $dto,
    //     CreateBonusAction $action,
    // ): JsonResponse {
    //     $bonus = $action($dto);
    //     $this->addFlash('success', 'Bonus created');

    //     return $this->successResponse($bonus);
    // }

    // #[Route(path: "/{id<\d+>}", methods: ['PATCH'])]
    // #[OA\Patch(
    //     summary: 'Update bonus',
    //     requestBody: new OA\RequestBody(
    //         content: new OA\JsonContent(ref: new Model(type: BonusRequestDto::class, groups: ['update'])),
    //         description: 'Bonus data.',
    //         required: true
    //     ),
    //     responses: [
    //         new OA\Response(
    //             response: 204,
    //             description: 'Successfully.',
    //         ),
    //         new OA\Response(
    //             response: 400,
    //             description: 'Bad request.',
    //             content: new OA\JsonContent(
    //                 ref: new Model(type: ErrorResponse::class),
    //             )
    //         ),
    //     ]
    // )]
    // public function update(
    //     #[MapRequestPayload(
    //         serializationContext: ['groups' => ['update']],
    //         validationGroups: ['update']
    //     )] BonusRequestDto $dto,
    //     int $id,
    //     UpdateBonusAction $action,
    // ): JsonResponse {
    //     $this->existsValidate($id, Bonus::class);
    //     $action($id, $dto);
    //     $this->addFlash('success', 'Bonus updated');

    //     return $this->emptyResponse();
    // }

    // #[Route(path: "/{id<\d+>}", methods: ['DELETE'])]
    // #[OA\Delete(
    //     summary: 'Delete bonus',
    //     responses: [
    //         new OA\Response(
    //             response: 204,
    //             description: 'Successfully.',
    //         ),
    //         new OA\Response(
    //             response: 400,
    //             description: 'Bad request.',
    //             content: new OA\JsonContent(
    //                 ref: new Model(type: ErrorResponse::class),
    //             )
    //         ),
    //     ]
    // )]
    // public function delete(int $id, DeleteBonusAction $action): JsonResponse
    // {
    //     $this->existsValidate($id, Bonus::class);
    //     $action($id);
    //     $this->addFlash('success', 'Bonus deleted');

    //     return $this->emptyResponse();
    // }
}
