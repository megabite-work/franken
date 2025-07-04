<?php

declare(strict_types=1);

namespace App\Enum;

enum UserLanguage: string
{
    case UZBEK_LATIN = 'uz';
    case UZBEK_CYRILLIC = 'uzc';
    case RUSSIAN = 'ru';

    public function label(): string
    {
        return match ($this) {
            self::UZBEK_LATIN => 'Uzbek (Latin)',
            self::UZBEK_CYRILLIC => 'Узбек (Кириллица)',
            self::RUSSIAN => 'Russian',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
