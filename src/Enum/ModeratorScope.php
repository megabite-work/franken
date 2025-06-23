<?php

declare(strict_types=1);

namespace App\Enum;

enum ModeratorScope: string
{
    case ESTATE_SALE = 'estate_sale';
    case ESTATE_RENT = 'estate_rent';
    case CAR_SALE = 'car_sale';
    case CAR_RENT = 'car_rent';
    case ESTATE_SERVICE = 'estate_service';
    case CAR_SERVICE = 'car_service';

    public function label(): string
    {
        return match ($this) {
            self::ESTATE_SALE => 'Mulk sotuvi',
            self::ESTATE_RENT => 'Mulk ijarasi',
            self::CAR_SALE => 'Transport sotuvi',
            self::CAR_RENT => 'Transport ijarasi',
            self::ESTATE_SERVICE => 'Ko‘chmas mulk xizmatlari',
            self::CAR_SERVICE => 'Transport xizmatlari',
        };
    }

    public function scope(): ModeratorType
    {
        return match ($this) {
            self::ESTATE_SALE,
            self::ESTATE_RENT,
            self::CAR_SALE,
            self::CAR_RENT => ModeratorType::ANNOUNCEMENT,

            self::ESTATE_SERVICE,
            self::CAR_SERVICE => ModeratorType::SERVICE,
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
}
