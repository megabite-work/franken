<?php

declare(strict_types=1);

namespace App\Service;

final class PhoneNumberSanitizer
{
    public static function sanitize(string $phoneNumber): string
    {
        return preg_replace('#[\(\)\+\- ]#', '', $phoneNumber);
    }
}
