<?php

declare(strict_types=1);

namespace App\Dto\UserCarAnnouncement;

use App\Doctrine\Paginator\Paginator;
use App\Dto\UserFavorite\UserFavoriteFilterInterface;
use App\Entity\Category;
use App\Entity\CurrencyRate;
use App\Entity\Service;
use App\Entity\User;
use App\Entity\UserCarAnnouncement;
use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserCarAnnouncementQueryDto implements UserFavoriteFilterInterface
{
    public function __construct(
        #[Groups(['client', 'admin', 'client', 'admin'])]
        #[Assert\All(
            constraints: [
                new Exists(Category::class, groups: ['client', 'admin', 'client', 'admin']),
            ],
            groups: ['client', 'admin', 'client', 'admin']
        )]
        public ?array $categoryIds = null,
        #[Groups(['client', 'admin', 'client', 'admin'])]
        #[Exists(Service::class)]
        public ?int $serviceId = null,
        #[Groups(['client', 'admin'])]
        #[Exists(User::class)]
        public ?int $userId = null,
        #[Groups(['client', 'admin', 'client', 'admin'])]
        #[Assert\Length(min: 3, max: 4, groups: ['client', 'admin', 'client', 'admin'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'], groups: ['client', 'admin', 'client', 'admin'])]
        public ?string $order = 'ASC',
        #[Groups(['client', 'admin', 'client', 'admin'])]
        #[Assert\Length(min: 3, max: 4, groups: ['client', 'admin', 'client', 'admin'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'], groups: ['client', 'admin', 'client', 'admin'])]
        public ?string $priceOrder = 'ASC',
        #[Groups(['client', 'admin', 'client', 'admin'])]
        #[Assert\Date(groups: ['client', 'admin', 'client', 'admin'])]
        public ?string $from = null,
        #[Groups(['client', 'admin', 'client', 'admin'])]
        #[Assert\Date(groups: ['client', 'admin', 'client', 'admin'])]
        public ?string $to = null,
        #[Groups(['client', 'admin', 'client', 'admin'])]
        #[Assert\Choice(choices: UserCarAnnouncement::STATUSES, groups: ['client', 'admin', 'client', 'admin'])]
        public ?string $status = null,
        #[Groups(['client', 'admin', 'client', 'admin'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['client', 'admin', 'client', 'admin']),
            ],
            groups: ['client', 'admin', 'client', 'admin']
        )]
        public ?array $regions = null,
        #[Groups(['client', 'admin', 'client', 'admin'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['client', 'admin', 'client', 'admin']),
            ],
            groups: ['client', 'admin', 'client', 'admin']
        )]
        public ?array $districts = null,
        #[Groups(['client', 'admin'])]
        public ?float $priceFrom = null,
        #[Groups(['client', 'admin'])]
        public ?float $priceTo = null,
        #[Groups(['client', 'admin', 'client', 'admin'])]
        #[Assert\Choice(choices: CurrencyRate::CURRENCY_TYPES, groups: ['client', 'admin', 'client', 'admin'])]
        public ?string $currency = CurrencyRate::UZS,
        #[Assert\Choice(choices: ['latest', 'cheaper_than_avg', 'expensive_than_avg', 'price_asc', 'price_desc'], groups: ['client', 'admin', 'client', 'admin'])]
        public ?string $sort = null,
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
