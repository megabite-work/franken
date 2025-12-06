<?php

declare(strict_types=1);

namespace App\MessageHandler\Query\V1\Onboarding;

use App\Dto\Mobile\V1\Onboarding\GetActiveOnboardingDto;
use App\Message\Query\V1\Onboarding\GetActiveOnboardingQuery;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final class GetActiveOnboardingQueryHandler
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function __invoke(GetActiveOnboardingQuery $query): array
    {
        $rows = $this->em
            ->getConnection()
            ->executeQuery(
                'SELECT id, data FROM onboarding WHERE data @> :filter',
                ['filter' => json_encode(['active' => true])]
            )
            ->fetchAllAssociative();

        if (empty($rows)) {
            return [];
        }

        return array_map(
            function (array $row): GetActiveOnboardingDto {
                $data = json_decode($row['data'], true);

                if (!is_array($data)) {
                    throw new \RuntimeException('Invalid JSON format in onboarding.data for ID ' . $row['id']);
                }

                $data['id'] = $row['id'];

                return GetActiveOnboardingDto::fromArray($data);
            },
            $rows
        );
    }
}
