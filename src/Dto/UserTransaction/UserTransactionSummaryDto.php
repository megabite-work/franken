<?php

declare(strict_types=1);

namespace App\Dto\UserTransaction;

use OpenApi\Attributes as OA;

final readonly class UserTransactionSummaryDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $count,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $input,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $output,
        #[OA\Property(type: 'float', example: 10000)]
        public ?float $reserved,
    ) {}

    public static function fromArray(?array $data): ?static
    {
        return $data
            ? new static(
                count: (int) $data['count'] ?? 0,
                input: (float) $data['totalinputamount'] ?? 0,
                output: (float) $data['totaloutputamount'] ?? 0,
                reserved: (float) $data['totalreservedamount'] ?? 0,
            )
            : null;
    }
}
