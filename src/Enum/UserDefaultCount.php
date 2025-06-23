<?php

declare(strict_types=1);

namespace App\Enum;

enum UserDefaultCount: int
{
    case VIEW = 3;
    case POST = 1;

    public function label(): string
    {
        return match ($this) {
            self::VIEW => "E'lon ko'rish",
            self::POST => "E'lon joylashtirish",
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
