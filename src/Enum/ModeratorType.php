<?php

declare(strict_types=1);

namespace App\Enum;

use App\Enum\ModeratorScope;

enum ModeratorType: string
{
    case ANNOUNCEMENT = 'announcement';
    case SERVICE = 'service';

    public const VALUES = [
        self::ANNOUNCEMENT->value,
        self::SERVICE->value
    ];
    
    public function label(): string
    {
        return match ($this) {
            self::ANNOUNCEMENT => "E'lon joylashtirish",
            self::SERVICE => 'Qo‘shimcha xizmatlar',
            default => '',
        };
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

    public function scopes(): array
    {
        return match ($this) {
            self::ANNOUNCEMENT => [ModeratorScope::ESTATE_SALE, ModeratorScope::ESTATE_RENT, ModeratorScope::CAR_SALE, ModeratorScope::CAR_RENT],
            self::SERVICE => [ModeratorScope::ESTATE_SERVICE, ModeratorScope::CAR_SERVICE],
        };
    }
}
