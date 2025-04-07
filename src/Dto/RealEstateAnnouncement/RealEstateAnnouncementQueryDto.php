<?php

declare(strict_types=1);

namespace App\Dto\RealEstateAnnouncement;

use App\Entity\RealEstateAnnouncement;
use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class RealEstateAnnouncementQueryDto
{
    public function __construct(
        #[Groups(['client', 'admin'])]
        #[Exists('App\Entity\Category')]
        public ?int $categoryId = null,
        #[Groups(['client', 'admin'])]
        #[Exists('App\Entity\Service')]
        public ?int $serviceId = null,
        #[Groups(['admin'])]
        #[Assert\Length(min: 3, max: 4, groups: ['admin'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'], groups: ['admin'])]
        public ?string $order = 'ASC',
        #[Groups(['admin'])]
        #[Assert\Length(min: 3, max: 4, groups: ['admin'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'], groups: ['admin'])]
        public ?string $priceOrder = 'ASC',
        #[Groups(['admin'])]
        #[Assert\Date(groups: ['admin'])]
        public ?string $from = null,
        #[Groups(['admin'])]
        #[Assert\Date(groups: ['admin'])]
        public ?string $to = null,
        #[Groups(['admin'])]
        #[Assert\Choice(choices: RealEstateAnnouncement::STATUSES, groups: ['admin'])]
        public ?string $status = null,
        #[Groups(['admin'])]
        #[Assert\Length(max: 255, groups: ['admin'])]
        public ?string $region = null,
        #[Groups(['admin'])]
        #[Assert\Length(max: 255, groups: ['admin'])]
        public ?string $district = null,
        #[Groups(['admin'])]
        #[Assert\All(
            constraints: [
                new Assert\NotBlank(groups: ['admin']),
                new Assert\Length(max: 255, groups: ['admin']),
                new Assert\Type('string', groups: ['admin'])
            ],
            groups: ['admin']
        )]
        public ?array $infrastructures = null,
        #[Groups(['admin', 'client'])]
        public ?float $priceFrom = null,
        #[Groups(['admin', 'client'])]
        public ?float $priceTo = null,
        #[Groups(['client', 'admin'])]
        #[Assert\Choice(choices: ['uzs', 'usd'], groups: ['client', 'admin'])]
        public ?string $currency = 'uzs',
    ) {}
}
