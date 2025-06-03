<?php

declare(strict_types=1);

namespace App\Enum;

enum AnnouncementType: string
{
    case ESTATE = 'estate';
    case CAR = 'car';

    public function label(): string
    {
        return match ($this) {
            self::ESTATE => 'Estate',
            self::CAR => 'Transport',
        };
    }

    public static function toArray(): array
    {
        return array_map(fn(self $case) => $case->value, self::cases());
    }
}