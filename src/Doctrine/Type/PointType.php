<?php

declare(strict_types=1);

namespace App\Doctrine\Type;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

class PointType extends Type
{
    public const POINT = 'point';

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return 'GEOGRAPHY(POINT, 4326)';
    }

    public function convertToDatabaseValue($location, AbstractPlatform $platform): string
    {
        if (!is_array($location) || !isset($location['latitude']) || !isset($location['longitude'])) {
            throw new \InvalidArgumentException("Invalid location format");
        }

        return sprintf('SRID=4326;POINT(%F %F)', $location['longitude'], $location['latitude']);
    }

    public function convertToPHPValue($location, AbstractPlatform $platform): ?array
    {
        if ($location === null) {
            return null;
        }

        sscanf($location, 'POINT(%F %F)', $longitude, $latitude);

        return ['latitude' => $latitude, 'longitude' => $longitude];
    }

    public function getName(): string
    {
        return self::POINT;
    }
}
