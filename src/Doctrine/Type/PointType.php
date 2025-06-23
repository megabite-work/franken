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

    public function convertToDatabaseValue($location, AbstractPlatform $platform): ?string
    {
        if (null === $location) {
            return null;
        }
        if (!is_array($location) || !isset($location['latitude']) || !isset($location['longitude'])) {
            throw new \InvalidArgumentException('Invalid location format');
        }

        return sprintf('SRID=4326;POINT(%f %f)', $location['longitude'], $location['latitude']);
    }

    public function convertToPHPValue($location, AbstractPlatform $platform): ?array
    {
        if (null === $location) {
            return null;
        }
        if (str_starts_with($location, 'SRID=')) {
            $location = substr($location, strpos($location, ';') + 1);
        }

        sscanf($location, 'POINT(%f %f)', $longitude, $latitude);

        return ['longitude' => $longitude, 'latitude' => $latitude];
    }

    public function convertToPHPValueSQL($sqlExpr, $platform)
    {
        return sprintf('ST_AsText(%s)', $sqlExpr);
    }

    public function getName(): string
    {
        return self::POINT;
    }
}
