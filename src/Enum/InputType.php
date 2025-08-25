<?php

declare(strict_types=1);

namespace App\Enum;

enum InputType: string
{
    case TEXT = "text";
    case NUMBER = "number";
    case RADIO = "radio";
    case CHECKBOX = "checkbox";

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
            self::TEXT => 'Matn',
            self::NUMBER => 'Raqam',
            self::RADIO => 'Radio',
            self::CHECKBOX => 'Checkbox',
        };
    }
}
