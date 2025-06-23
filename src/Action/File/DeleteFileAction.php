<?php

declare(strict_types=1);

namespace App\Action\File;

use App\Repository\FileRepository;
use App\Service\MinioService;
use Doctrine\ORM\EntityManagerInterface;

final class DeleteFileAction
{
    public function __construct(
        private EntityManagerInterface $em,
        private FileRepository $repo,
        private MinioService $minioService,
    ) {
    }

    public function __invoke(string $fileKey): void
    {
        $file = $this->repo->findOneBy(['fileKey' => $fileKey]);
        $fileName = $file->getFileName();
        if ($this->minioService->deleteFile($fileName)) {
            $file = $this->repo->findOneBy(['fileName' => $fileName]);
            $this->em->remove($file);
            $this->em->flush();
        }
    }
}
