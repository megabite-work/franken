<?php

declare(strict_types=1);

namespace App\MessageHandler\Query\V1\DeviceToken;

use App\Dto\Mobile\V1\DeviceToken\GetDeviceTokenDto;
use App\Message\Query\V1\DeviceToken\GetDeviceTokenQuery;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final class GetDeviceTokenQueryHandler
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function __invoke(GetDeviceTokenQuery $query): GetDeviceTokenDto
    {
        $row = $this->em
            ->getConnection()
            ->executeQuery(
                'SELECT id, platform, token, language, data, created_at FROM device_token WHERE token = :token',
                ['token' => $query->token]
            )
            ->fetchAssociative();

        if (empty($row)) {
            throw new NotFoundHttpException(message: 'Device token not found', code: 404);
        }

        $data = json_decode($row['data'], true);

        $row['post'] = $data['post'] ?? null;
        $row['view'] = $data['view'] ?? null;
        unset($row['data']);

        return GetDeviceTokenDto::fromArray($row);
    }
}
