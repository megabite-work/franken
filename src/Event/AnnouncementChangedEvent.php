<?php

declare(strict_types=1);

namespace App\Event;

use Symfony\Contracts\EventDispatcher\Event;

final class AnnouncementChangedEvent extends Event
{
    public function __construct(
        private int $announcementId,
        private ?array $tariffIds = null,
    ) {}

    public function getAnnouncementId(): int
    {
        return $this->announcementId;
    }

    public function getTariffIds(): ?array
    {
        return $this->tariffIds;
    }
}
