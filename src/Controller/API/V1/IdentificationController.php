<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Controller\AbstractController;
use App\Entity\User;
use App\Service\MyID\Manager\IdentificationManager;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Model\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/identifications', format: 'json')]
#[OA\Tag(name: 'Identification')]
class IdentificationController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private IdentificationManager $identificationManager
    ) {}

    // #[Route('/challenge', name: 'challenge', methods: ['POST'])]
    // // #[OA\RequestBody(
    // //     description: 'Challenge user.',
    // //     content: new Model(type: ChallengeType::class)
    // // )]
    // public function challenge(Request $request): JsonResponse
    // {
    //     /** @var User $user */
    //     $user = $this->getUser();
    //     if (!$user) {
    //         return ApiErrorResponse::createWithCode(ErrorCode::UNAUTHORIZED);
    //     }

    //     $identification = $this->identificationManager->initialize($user, $request->getClientIp());
    //     $this->entityManager->flush();

    //     return new ApiResponse([
    //         'requestId' => $identification->getChallenge(),
    //         'client' => \base64_encode(\json_encode($this->myidClientSdkOptions)),
    //         'ttl' => $identification->getExpireTtl(),
    //         'ip' => $identification->getIp(),
    //     ]);
    // }
}
