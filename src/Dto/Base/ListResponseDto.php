<?php

namespace App\Dto\Base;

final readonly class ListResponseDto
{
    public function __construct(
        public ?array $data = [],
        public ?array $pagination = [],
    ) {}
}
