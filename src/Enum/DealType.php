<?php

declare(strict_types=1);

namespace App\Enum;

enum DealType: string
{
    case SALE = 'sale';
    case RENT = 'rent';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function forDashboard(): array
    {
        return array_map(
            fn(self $type) => ['value' => $type->value, 'label' => $type->label()],
            self::cases()
        );
    }

    public function label(): string
    {
        return match ($this) {
            self::SALE => 'Sotuv',
            self::RENT => 'Ijara',
        };
    }

    public function getSlugKey(): string
    {
        return match ($this) {
            self::SALE => 'S',
            self::RENT => 'I',
        };
    }
}
