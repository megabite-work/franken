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
            self::ESTATE => "Ko'chmas mulk",
            self::CAR => "Transport",
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function getSlugKey(): string
    {
        return match ($this) {
            self::ESTATE => 'KM',
            self::CAR => 'TV',
        };
    }
}
