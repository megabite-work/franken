<?php

declare(strict_types=1);

namespace App\Doctrine\Type;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\ConversionException;
use Doctrine\DBAL\Types\Type;

class JsonUnicodeType extends Type
{
    public const JSON_UNICODE = 'json_unicode';

    public function getSQLDeclaration(array $column, AbstractPlatform $platform)
    {
        return $platform->getJsonTypeDeclarationSQL($column);
    }

    public function convertToDatabaseValue($attributeValue, AbstractPlatform $platform)
    {
        if ($attributeValue === null) {
            return null;
        }

        try {
            return json_encode($attributeValue, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
        } catch (\JsonException $e) {
            throw ConversionException::conversionFailedSerialization($attributeValue, 'json', $e->getMessage(), $e);
        }
    }

    public function convertToPHPValue($attributeValue, AbstractPlatform $platform)
    {
        if ($attributeValue === null || $attributeValue === '') {
            return null;
        }

        if (is_resource($attributeValue)) {
            $attributeValue = stream_get_contents($attributeValue);
        }

        try {
            return json_decode($attributeValue, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw ConversionException::conversionFailed($attributeValue, $this->getName(), $e);
        }
    }

    public function getName()
    {
        return self::JSON_UNICODE;
    }
}
