<?php

declare(strict_types=1);

namespace App\MessageHandler\Query\V1\Main;

use App\Dto\Mobile\V1\Main\GetMainPageDto;
use App\Message\Query\V1\Main\GetMainPageQuery;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final class GetMainPAgeQueryHandler
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function __invoke(GetMainPageQuery $query): array
    {
        $rows = $this->em
            ->getConnection()
            ->executeQuery(
                "SELECT 
                        (SELECT COUNT(a.id) FROM announcement a WHERE a.discriminator = c.type AND a.deal_type = cdt.deal_type) AS count,
                        cdt.deal_type,
                        cdt.is_active,
                        c.title,
                        c.type
                    FROM category_deal_type cdt
                    JOIN category c ON cdt.category_id = c.id",
                ['filter' => json_encode(['active' => true])]
            )
            ->fetchAllAssociative();

        if (empty($rows)) {
            return [];
        }

        return array_map(
            function (array $row): GetMainPageDto {
                $data = json_decode($row['data'], true);

                if (!is_array($data)) {
                    throw new \RuntimeException('Invalid JSON format in onboarding.data for ID ' . $row['id']);
                }

                $data['id'] = $row['id'];

                return GetMainPageDto::fromArray($data);
            },
            $rows
        );
    }
}
