<?php

declare(strict_types=1);

namespace App\Action\Message;

use App\Entity\Announcement;
use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use App\Repository\FileRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AssignFileToTargetAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private FileRepository $repo,
    ) {}

    public function __invoke(array $files, $entity): void
    {
        $filesPath = array_column($files, 'url');
        $indexedFiles = $this->repo->findAllIndexedByPath($filesPath);

        foreach ($files as $item) {
            $file = $indexedFiles[$item['url']];
            $file->setSubtype($item['subtype'] ?? null)
                ->setTitle($item['title'] ?? null)
                ->setTargetClass($this->getTargetClass($entity))
                ->setTargetId($entity->getId());
        }
        
        $this->em->flush();
    }

    private function getTargetClass($entity): ?string
    {
        return match (true) {
            $entity instanceof RealEstateAnnouncement => Announcement::TYPE_ESTATE,
            $entity instanceof UserCarAnnouncement => Announcement::TYPE_CAR,
            default => null,
        };
    }
}
