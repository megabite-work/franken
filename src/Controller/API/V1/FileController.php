<?php

declare(strict_types=1);

namespace App\Controller\API\V1;

use App\Action\File\CreateFileAction;
use App\Action\Message\DeleteFileAction;
use App\Controller\AbstractController;
use App\Dto\Response\ErrorResponse;
use App\Service\MinioService;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapUploadedFile;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;

#[Route('/files', format: 'json')]
#[OA\Tag(name: 'File')]
class FileController extends AbstractController
{
    public function __construct(
        private MinioService $minioService
    ) {}

    #[Route('', methods: ['POST'])]
    #[OA\Post(
        summary: 'Upload a files',
        requestBody: new OA\RequestBody(
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'files[]',
                            type: 'array',
                            items: new OA\Items(
                                type: 'string',
                                format: 'binary'
                            ),
                            description: 'Multiple files'
                        ),
                    ],
                    required: ['files[]']
                )
            ),
            required: true
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'File successfully uploaded.',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        type: 'string',
                        example: 'https://minio.example.com/bucket-name/file-name.jpg'
                    )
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
    public function upload(
        #[MapUploadedFile(
            new Assert\File(
                maxSize: '10M',
                extensions: ['jpeg', 'avif', 'jpg', 'png', 'gif', 'webp', 'svg', 'mp4', 'webm', 'ogg']
            ),
            name: 'files'
        )] array $files,
        CreateFileAction $action
    ): JsonResponse {
        return $this->successResponse($action($files, $this->getUser()));
    }

    #[Route('/{fileName}', methods: ['GET'])]
    public function download(string $fileName): Response
    {
        $content = $this->minioService->download($fileName);

        return new Response($content, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    #[Route('/{fileName}', methods: ['DELETE'])]
    public function delete(string $fileName, DeleteFileAction $action): JsonResponse
    {
        $action($fileName);

        return $this->emptyResponse();
    }
}
