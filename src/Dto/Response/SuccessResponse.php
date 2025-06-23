<?php

namespace App\Dto\Response;

final readonly class SuccessResponse
{
    public function __construct(
        public mixed $data,
    ) {
    }
}
