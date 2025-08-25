<?php

declare(strict_types=1);

namespace App\Enum;

enum UserDefaultCount: string
{
    case VIEW = 'view';
    case POST = 'post';
    case DURATION = 'duration';

    public function label(): string
    {
        return match ($this) {
            self::VIEW => "Bepul e'lon ko'rish",
            self::POST => "Bepul e'lon joylashtirish",
            self::DURATION => "Bepul e'lon joylashtirish muddati (kun)",
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
