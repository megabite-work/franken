<?php

namespace App\Factory;

use App\Entity\ModerationHistory;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;


final class ModerationHistoryFactory extends PersistentProxyObjectFactory
{
    public static function class(): string
    {
        return ModerationHistory::class;
    }

    protected function defaults(): array
    {
        return [
            'announcement' => null,
            'moderator' => null,
            'status' => ModerationHistory::STATUS_PENDING,
            'startedAt' => new \DateTimeImmutable(),
            'finishedAt' => null,
        ];
    }

    protected function initialize(): static
    {
        return $this;
    }
}