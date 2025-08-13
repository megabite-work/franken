<?php

namespace App\Factory;

use App\Entity\Service;
use App\Enum\AnnouncementType;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class ServiceFactory extends PersistentProxyObjectFactory
{
    public static function class(): string
    {
        return Service::class;
    }

    protected function defaults(): array
    {
        return [
            'title' => ['uz' => self::faker()->words(2, true), 'ru' => self::faker()->words(2, true), 'uzc' => self::faker()->words(2, true)],
            'image' => self::faker()->imageUrl(640, 480, 'business'),
            'price' => self::faker()->randomFloat(2, 0, 1000),
            'description' => ['uz' => self::faker()->sentences(asText: true), 'ru' => self::faker()->sentences(asText: true), 'uzc' => self::faker()->sentences(asText: true)],
            'type' => self::faker()->randomElement(Service::TYPES),
            'sort' => self::faker()->randomNumber(),
            'isActive' => self::faker()->boolean(),
            'announcementType' => self::faker()->randomElement(AnnouncementType::cases()),
            'createdAt' => self::faker()->dateTime(),
            'updatedAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this;
    }
}