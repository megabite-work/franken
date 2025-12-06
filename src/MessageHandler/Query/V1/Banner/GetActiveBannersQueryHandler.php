<?php

declare(strict_types=1);

namespace App\MessageHandler\Query\V1\Banner;

use App\Dto\Mobile\V1\Banner\GetActiveBannerDto;
use App\Message\Query\V1\Banner\GetActiveBannersQuery;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final class GetActiveBannersQueryHandler
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function __invoke(GetActiveBannersQuery $query): array
    {
        $rows = $this->em
            ->getConnection()
            ->executeQuery(
                'SELECT id, data FROM banner WHERE data @> :filter',
                ['filter' => json_encode(['active' => true])]
            )
            ->fetchAllAssociative();

        if (empty($rows)) {
            return [];
        }

        return array_map(
            function (array $row): GetActiveBannerDto {
                $data = json_decode($row['data'], true);

                if (!is_array($data)) {
                    throw new \RuntimeException('Invalid JSON format in onboarding.data for ID ' . $row['id']);
                }

                $data['id'] = $row['id'];

                return GetActiveBannerDto::fromArray($data);
            },
            $rows
        );
    }
}
