<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

final readonly class AnnouncementAvgDto
{
    private function __construct(
        public ?float $rea = 0,
        public ?float $uca = 0,
    ) {}

    public static function fromArray(?array $avg): self
    {
        return new self(
            rea: $avg['rea'] ?: 0,
            uca: $avg['uca'] ?: 0,
        );
    }
}
