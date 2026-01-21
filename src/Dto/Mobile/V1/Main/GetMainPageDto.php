<?php

declare(strict_types=1);

namespace App\Dto\Mobile\V1\Main;

final readonly class GetMainPageDto
{
    public function __construct(
        public ?array $estate,
        public ?string $car,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            estate: $data['estate'] ?? null,
            car: $data['car'] ?? null,
        );
    }
}
