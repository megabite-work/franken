<?php

declare(strict_types=1);

namespace App\Action\File;

use App\Entity\File;
use App\Entity\User;
use App\Exception\ErrorException;
use App\Service\MinioService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class CreateFileAction
{
    public function __construct(
        private MinioService $minioService,
        private EntityManagerInterface $em
    ) {}

    public function __invoke(array $files, User $user): array
    {
        $data = \array_map(function (UploadedFile $uploadedFile) use ($user) {
            $fileName = \sprintf(
                '%s.%s',
                uniqid(),
                $uploadedFile->guessExtension() ?? 'jpg'
            );
            $mimeType = $uploadedFile->getMimeType();
            $filePath = $uploadedFile->getPathname();

            if ($this->minioService->uploadFile($filePath, $fileName)) {
                $path = $this->minioService->getFileUrl($fileName);

                $file = (new File())
                    ->setOriginalName($uploadedFile->getClientOriginalName())
                    ->setFileName($fileName)
                    ->setPath($path)
                    ->setSize($uploadedFile->getSize())
                    ->setMimeType($mimeType)
                    ->setCreatedBy($user);
                $this->em->persist($file);

                return $path;
            }

            return throw new ErrorException('File', 'File not uploaded: ' . $uploadedFile->getClientOriginalName());
        }, $files);

        $this->em->flush();

        return $data;
    }
}
