<?php

namespace App\Dto\Response;

final readonly class ListResponse
{
    public function __construct(
        public ?array $data = [],
        public ?array $pagination = null,
    ) {
    }
}
