<?php

declare(strict_types=1);

namespace App\Action\Announcement;

use App\Dto\Announcement\UpdateAnnouncementStatusDto;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AnnouncementActivatedAndDeactivatedAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private AnnouncementRepository $repo,
    ) {}

    public function __invoke(int $id, UpdateAnnouncementStatusDto $dto): void
    {
        $announcement = $this->repo->find($id);
        $announcement->setStatus($dto->status);
        $this->em->flush();
    }
}
