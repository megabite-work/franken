<?php

namespace App\Dto\Response;

use OpenApi\Attributes as OA;

final readonly class ErrorResponse
{
    public function __construct(
        #[OA\Property(
            type: 'array',
            items: new OA\Items(
                type: 'object',
                example: ['path' => 'Error path', 'error' => 'Error message']
            )
        )]
        public ?array $error,
    ) {
    }
}
