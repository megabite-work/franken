<?php

declare(strict_types=1);

namespace App\Enum;

enum UserRole: string
{
    case USER = 'ROLE_USER';
    case MODERATOR = 'ROLE_MODERATOR';
    case ADMIN = 'ROLE_ADMIN';
    case PARTNER = 'ROLE_PARTNER';

    public function label(): string
    {
        return match ($this) {
            self::USER => 'User',
            self::MODERATOR => 'Moderator',
            self::ADMIN => 'Admin',
            self::PARTNER => 'Hamkor',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
