<?php

declare(strict_types=1);

namespace App\Enum;

enum ModeratorType: string
{
    case ANNOUNCEMENT = 'announcement';
    case SERVICE = 'service';
    case ALL = 'all';

    public function label(): string
    {
        return match ($this) {
            self::ANNOUNCEMENT => "E'lon joylashtirish",
            self::SERVICE => 'Qo‘shimcha xizmatlar',
        };
    }

    public static function map(): array
    {
        return [
            self::ANNOUNCEMENT => [
                ModeratorScope::ESTATE_SALE,
                ModeratorScope::ESTATE_RENT,
                ModeratorScope::CAR_SALE,
                ModeratorScope::CAR_RENT,
            ],
            self::SERVICE => [
                ModeratorScope::ESTATE_SERVICE,
                ModeratorScope::CAR_SERVICE,
            ],
        ];
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function forDto()
    {
        return [
            'value' => $this->value,
            'label' => $this->label(),
        ];
    }
}
