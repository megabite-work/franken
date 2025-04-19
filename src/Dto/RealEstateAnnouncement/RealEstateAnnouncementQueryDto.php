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
        #[Groups(['client', 'admin'])]
        #[Assert\Length(min: 3, max: 4, groups: ['client', 'admin'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'], groups: ['client', 'admin'])]
        public ?string $order = 'ASC',
        #[Groups(['client', 'admin'])]
        #[Assert\Length(min: 3, max: 4, groups: ['client', 'admin'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'], groups: ['client', 'admin'])]
        public ?string $priceOrder = 'ASC',
        #[Groups(['client', 'admin'])]
        #[Assert\Date(groups: ['client', 'admin'])]
        public ?string $from = null,
        #[Groups(['client', 'admin'])]
        #[Assert\Date(groups: ['client', 'admin'])]
        public ?string $to = null,
        #[Groups(['client', 'admin'])]
        #[Assert\Choice(choices: RealEstateAnnouncement::STATUSES, groups: ['client', 'admin'])]
        public ?string $status = null,
        #[Groups(['client', 'admin'])]
        #[Assert\Length(max: 255, groups: ['client', 'admin'])]
        public ?string $region = null,
        #[Groups(['client', 'admin'])]
        #[Assert\Length(max: 255, groups: ['client', 'admin'])]
        public ?string $district = null,
        #[Groups(['client', 'admin'])]
        #[Assert\All(
            constraints: [
                new Assert\NotBlank(groups: ['client', 'admin']),
                new Assert\Length(max: 255, groups: ['client', 'admin']),
                new Assert\Type('string', groups: ['client', 'admin'])
            ],
            groups: ['client', 'admin']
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
