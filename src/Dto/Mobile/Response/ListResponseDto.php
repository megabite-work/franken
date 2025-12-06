<?php

declare(strict_types=1);

namespace App\Dto\Mobile\Response;

final class ListResponseDto
{
    public function __construct(
        public ?array $data = [],
        public ?array $pagination = null,
    ) {}
}