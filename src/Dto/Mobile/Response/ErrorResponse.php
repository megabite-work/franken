<?php

namespace App\Dto\Mobile\Response;

use OpenApi\Attributes as OA;

final readonly class ErrorResponse
{
    public function __construct(
        #[OA\Property(type: 'string', example: 'A descriptive error message')]
        public ?string $message,
        #[OA\Property(type: 'integer', example: 400)]
        public ?int $code,
        #[OA\Property(
            type: 'array',
            items: new OA\Items(
                type: 'object',
                example: ['path' => 'Error path', 'error' => 'Error message']
            )
        )]
        public ?array $error,
    ) {}
}
