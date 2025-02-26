<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ErrorException;
use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class MinioService
{
    private S3Client $s3Client;
    private string $bucketName;
    private string $endpoint;

    public function __construct(array $config)
    {
        $this->s3Client = new S3Client([
            'version' => $config['version'],
            'region'  => $config['region'],
            'endpoint' => $config['endpoint'],
            'use_path_style_endpoint' => $config['use_path_style_endpoint'],
            'credentials' => [
                'key'    => $config['access_key'],
                'secret' => $config['secret_key'],
            ],
            'http' => [
                'verify' => $config['secure']
            ]
        ]);

        $this->bucketName = $config['bucket'];
        $this->endpoint = $config['public_endpoint'];

        if (!$this->s3Client->doesBucketExist($this->bucketName)) {
            $this->s3Client->createBucket(['Bucket' => $this->bucketName]);
        }
    }

    public function uploadFile(string $filePath, string $fileName): bool
    {
        try {
            $this->s3Client->putObject([
                'Bucket' => $this->bucketName,
                'Key'    => $fileName,
                'SourceFile' => $filePath,
                'ACL'    => 'public-read',
            ]);
            return true;
        } catch (AwsException $e) {
            return false;
        }
    }

    public function getFileUrl(string $fileName): string
    {
        return $this->endpoint . '/' . $this->bucketName . '/' . $fileName;
    }

    public function deleteFile(string $fileName): bool
    {
        try {
            $this->s3Client->deleteObject([
                'Bucket' => $this->bucketName,
                'Key'    => $fileName,
            ]);
            return true;
        } catch (AwsException $e) {
            return false;
        }
    }

    public function upload($files): array
    {
        return array_map(function (UploadedFile $file) {
            $fileName = uniqid() . '.' . $file->guessExtension();
            $filePath = $file->getPathname();

            if ($this->uploadFile($filePath, $fileName)) {
                return $this->getFileUrl($fileName);
            }

            return throw new ErrorException('File', 'File not uploaded: ' . $file->getClientOriginalName());
        }, $files);
    }
}
