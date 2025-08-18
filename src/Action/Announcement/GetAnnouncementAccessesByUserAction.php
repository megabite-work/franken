<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Entity\AnnouncementAccess;
use App\Repository\AnnouncementAccessRepository;

final class GetAnnouncementAccessesByUserAction
{
    public function __construct(
        private AnnouncementAccessRepository $repo,
    ) {}

    public function __invoke(int $id): array
    {
        /** @var AnnouncementAccess[] $accesses */
        $accesses = $this->repo->findByUserId($id);

        $data = [];
        foreach ($accesses as $access) {
            if ($access->getTariffName() && !isset($data[$access->getTariffName()])) {
                $data[$access->getTariffName()] = [];
            }

            if ($access->getAnnouncement() && !isset($data[$access->getTariffName()][$access->getAnnouncement()->getId()])) {
                $data[$access->getTariffName()][$access->getAnnouncement()->getId()] = ['slug' => $access->getAnnouncement()->getSlug(), 'accesssedAt' => $access->getStartedAt()];
            }
        }

        return $data;
    }
}
