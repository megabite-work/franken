<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Entity\Announcement;
use Doctrine\ORM\EntityManagerInterface;

final class ToggleAnnouncementFrozenAction
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function __invoke(int $id): void
    {
        $announcement = $this->em->find(Announcement::class, $id);
        $announcement->setIsFrozen(! $announcement->isFrozen());
        $this->em->flush();
    }
}
