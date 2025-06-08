<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ErrorException;
use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class MinioService
{
    private S3Client $s3Client;
    private string $bucketName;
    private string $endpoint;

    public function __construct(#[Autowire(param: 'minio')] array $minio)
    {
        $this->s3Client = new S3Client([
            'version' => $minio['version'],
            'region'  => $minio['region'],
            'endpoint' => $minio['endpoint'],
            'use_path_style_endpoint' => $minio['usePathStyleEndpoint'],
            'credentials' => [
                'key'    => $minio['accessKey'],
                'secret' => $minio['secretKey'],
            ],
            'http' => [
                'verify' => $minio['secure']
            ]
        ]);

        $this->bucketName = $minio['bucket'];
        $this->endpoint = $minio['publicEndpoint'];

        if (!$this->s3Client->doesBucketExist($this->bucketName)) {
            $this->s3Client->createBucket(['Bucket' => $this->bucketName, 'ACL' => 'public-read']);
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

    public function download(string $fileName): string
    {
        $result = $this->s3Client->getObject([
            'Bucket' => $this->bucketName,
            'Key'    => $fileName,
        ]);

        return (string) $result['Body'];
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

    public function generateUrl(string $fileName)
    {
        return $this->s3Client->createPresignedRequest(
            $this->s3Client->getCommand('GetObject', [
                'Bucket' => $this->bucketName,
                'Key' => $fileName,
            ]),
            '+10 minutes'
        )->getUri();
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
