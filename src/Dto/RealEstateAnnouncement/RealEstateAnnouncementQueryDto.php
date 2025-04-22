<?php

declare(strict_types=1);

namespace App\Dto\RealEstateAnnouncement;

use App\Doctrine\Paginator\Paginator;
use App\Dto\UserFavorite\UserFavoriteFilterInterface;
use App\Entity\Category;
use App\Entity\CurrencyRate;
use App\Entity\RealEstateAnnouncement;
use App\Entity\Service;
use App\Entity\User;
use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class RealEstateAnnouncementQueryDto implements UserFavoriteFilterInterface
{
    public function __construct(
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Exists(Category::class, groups: ['client', 'admin', 'create', 'update']),
            ],
            groups: ['client', 'admin', 'create', 'update']
        )]
        public ?array $categoryIds = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Exists(Service::class)]
        public ?int $serviceId = null,
        #[Groups(['client', 'admin'])]
        #[Exists(User::class)]
        public ?int $userId = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\Length(min: 3, max: 4, groups: ['client', 'admin', 'create', 'update'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'], groups: ['client', 'admin', 'create', 'update'])]
        public ?string $order = 'ASC',
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\Length(min: 3, max: 4, groups: ['client', 'admin', 'create', 'update'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'], groups: ['client', 'admin', 'create', 'update'])]
        public ?string $priceOrder = 'ASC',
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\Date(groups: ['client', 'admin', 'create', 'update'])]
        public ?string $from = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\Date(groups: ['client', 'admin', 'create', 'update'])]
        public ?string $to = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\Choice(choices: RealEstateAnnouncement::STATUSES, groups: ['client', 'admin', 'create', 'update'])]
        public ?string $status = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['client', 'admin', 'create', 'update']),
            ],
            groups: ['client', 'admin', 'create', 'update']
        )]
        public ?array $regions = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['client', 'admin', 'create', 'update']),
            ],
            groups: ['client', 'admin', 'create', 'update']
        )]
        public ?array $districts = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\NotBlank(groups: ['client', 'admin', 'create', 'update']),
                new Assert\Length(max: 255, groups: ['client', 'admin', 'create', 'update']),
                new Assert\Type('string', groups: ['client', 'admin', 'create', 'update'])
            ],
            groups: ['client', 'admin', 'create', 'update']
        )]
        public ?array $infrastructures = null,
        #[Groups(['admin', 'client'])]
        public ?float $priceFrom = null,
        #[Groups(['admin', 'client'])]
        public ?float $priceTo = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\Choice(choices: CurrencyRate::CURRENCY_TYPES, groups: ['client', 'admin', 'create', 'update'])]
        public ?string $currency = CurrencyRate::UZS,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\Choice(choices: ['latest', 'cheaper_than_avg', 'expensive_than_avg', 'price_asc', 'price_desc'], groups: ['client', 'admin', 'create', 'update'])]
        public ?string $sort = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        public ?int $roomCount = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        public ?int $floorCount = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        public ?int $floor = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['client', 'admin', 'create', 'update']),
                new Assert\Type('string', groups: ['client', 'admin', 'create', 'update'])
            ],
            groups: ['client', 'admin', 'create', 'update']
        )]
        public ?array $homeDetails = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['client', 'admin', 'create', 'update']),
                new Assert\Type('string', groups: ['client', 'admin', 'create', 'update'])
            ],
            groups: ['client', 'admin', 'create', 'update']
        )]
        public ?array $buildingMaterials = null,
        #[Groups(['client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['client', 'admin', 'create', 'update']),
                new Assert\Type('string', groups: ['client', 'admin', 'create', 'update'])
            ],
            groups: ['client', 'admin', 'create', 'update']
        )]
        public ?array $priceOptions = null,
        #[Groups(['client', 'admin'])]
        #[Assert\Collection(fields: [
            'longitude' => [new Assert\NotBlank(groups: ['client', 'admin']), new Assert\Type(type: 'numeric', groups: ['client', 'admin']), new Assert\Range(min: -90, max: 90, groups: ['client', 'admin'])],
            'latitude' => [new Assert\NotBlank(groups: ['client', 'admin']), new Assert\Type(type: 'numeric', groups: ['client', 'admin']), new Assert\Range(min: -180, max: 180, groups: ['client', 'admin'])],
            'radius' => [new Assert\NotBlank(groups: ['client', 'admin']), new Assert\Type(type: 'integer', groups: ['client', 'admin']), new Assert\Positive(groups: ['client', 'admin'])],
        ], groups: ['client', 'admin'])]
        public ?array $location = null,
        #[Groups(['client', 'admin'])]
        public bool $count = false,
        #[Groups(['client', 'admin'])]
        #[Assert\Positive(groups: ['client', 'admin'])]
        public int $page = 1,
        #[Groups(['client', 'admin'])]
        #[Assert\Positive(groups: ['client', 'admin'])]
        public int $perPage = Paginator::ITEMS_PER_PAGE
    ) {}

    public function toArray(): array
    {
        return get_class_vars(static::class);
    }

    public static function fromArray(array $data): static
    {
        $dto = new static();

        foreach ($data as $key => $value) {
            if (property_exists(static::class, $key)) {
                $dto->{$key} = $value;
            }
        }

        return $dto;
    }
}
