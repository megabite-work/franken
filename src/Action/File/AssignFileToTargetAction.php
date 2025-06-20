<?php

declare(strict_types=1);

namespace App\Action\File;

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
                ->setTargetClass($entity->getType()?->value)
                ->setTargetId($entity->getId());
        }
        
        $this->em->flush();
    }
}
