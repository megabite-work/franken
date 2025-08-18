<?php

declare(strict_types=1);

namespace App\Dto\User;

final readonly class UserSummaryDto
{
    private function __construct(
        public ?int $count,
        public ?int $identifiedCount,
        public ?int $noIdentifiedCount,
        public ?float $balance,
        public ?float $usedBalance,
        public ?int $userTariffCount,
        public ?int $announcementAccessCount,
        public ?int $announcementCount,
        public ?int $countEnabledPushNotification,
    ) {}

    public static function fromArray(array $data): ?static
    {
        return new static(
            count: $data['count'],
            identifiedCount: $data['identifiedCount'],
            noIdentifiedCount: $data['noIdentifiedCount'],
            balance: floatval($data['balance']),
            usedBalance: abs(floatval($data['usedBalance']) - floatval($data['balance'])),
            announcementCount: $data['announcementCount'],
            announcementAccessCount: $data['announcementAccessCount'],
            userTariffCount: $data['userTariffCount'],
            countEnabledPushNotification: $data['countEnabledPushNotification'],
        );
    }
}
