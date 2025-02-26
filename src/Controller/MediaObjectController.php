<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\MinioService;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapUploadedFile;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;

#[Route('/api/media-object')]
#[OA\Tag(name: 'Media Object')]
class MediaObjectController extends AbstractController
{
    public function __construct(
        private MinioService $minioService
    ) {}

    #[Route('/upload', methods: ['POST'])]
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
                description: 'File upload failed.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'error',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'path',
                                        type: 'string',
                                        example: 'Media Object',
                                        description: 'The path of the file that caused the error.'
                                    ),
                                    new OA\Property(
                                        property: 'error',
                                        type: 'string',
                                        example: 'File too large',
                                        description: 'The error message.'
                                    ),
                                ]
                            )
                        )
                    ]

                )
            ),
        ]
    )]
    #[Security(name: null)]
    public function upload(
        #[MapUploadedFile(
            new Assert\File(
                maxSize: '10M',
                extensions: ['pdf', 'jpeg', 'jpg', 'png', 'gif', 'webp', 'svg', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx']
            ),
            name: 'files'
        )] array $files
    ): Response {
        $uploadedFiles = $this->minioService->upload($files);

        return $this->successResponse($uploadedFiles);
    }
}
