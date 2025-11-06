<?php

declare(strict_types=1);

namespace App\Action\AnnouncementHistory;

use Doctrine\ORM\EntityManagerInterface;

final class AnnouncementCreatedAction
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}
}
