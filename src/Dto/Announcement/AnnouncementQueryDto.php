<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use App\Doctrine\Paginator\Paginator;
use App\Entity\Announcement;
use App\Entity\Category;
use App\Entity\CurrencyRate;
use App\Entity\User;
use App\Enum\AnnouncementType;
use App\Enum\DealType;
use App\Validator\Exists;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final readonly class AnnouncementQueryDto
{
    public function __construct(
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Choice(callback: [AnnouncementType::class, 'values'], groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        public ?string $type = null,
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Exists(Category::class, groups: ['estate', 'car', 'client', 'admin', 'create', 'update']),
            ],
            groups: ['estate', 'car', 'client', 'admin', 'create', 'update']
        )]
        public ?array $categoryIds = null,
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Choice(callback: [DealType::class, 'values'], groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        public ?string $dealType = null,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[Exists(User::class)]
        public ?int $userId = null,
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Length(min: 3, max: 4, groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'], groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        public ?string $order = 'DESC',
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Length(min: 3, max: 4, groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Choice(choices: ['ASC', 'DESC'], groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        public ?string $priceOrder = 'ASC',
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Date(groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        public ?string $from = null,
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Date(groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        public ?string $to = null,
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Choice(choices: Announcement::STATUSES, groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        public ?string $status = null,
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['estate', 'car', 'client', 'admin', 'create', 'update']),
            ],
            groups: ['estate', 'car', 'client', 'admin', 'create', 'update']
        )]
        public ?array $regions = null,
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['estate', 'car', 'client', 'admin', 'create', 'update']),
            ],
            groups: ['estate', 'car', 'client', 'admin', 'create', 'update']
        )]
        public ?array $districts = null,
        #[Groups(['admin', 'client'])]
        public ?float $priceFrom = null,
        #[Groups(['admin', 'client'])]
        public ?float $priceTo = null,
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Choice(choices: CurrencyRate::CURRENCY_TYPES, groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        public ?string $currency = CurrencyRate::UZS,
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Choice(choices: ['latest', 'cheaper_than_avg', 'expensive_than_avg', 'price_asc', 'price_desc'], groups: ['estate', 'car', 'client', 'admin', 'create', 'update'])]
        public ?string $sort = null,
        #[Groups(['estate', 'car', 'client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['estate', 'car', 'client', 'admin', 'create', 'update']),
                new Assert\Type('string', groups: ['estate', 'car', 'client', 'admin', 'create', 'update']),
            ],
            groups: ['estate', 'car', 'client', 'admin', 'create', 'update']
        )]
        public ?array $priceOptions = null,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[Assert\Type(type: 'numeric', groups: ['estate', 'car', 'client', 'admin'])]
        #[Assert\Range(min: -180, max: 180, groups: ['estate', 'car', 'client', 'admin'])]
        public ?float $longitude = null,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[Assert\Type(type: 'numeric', groups: ['estate', 'car', 'client', 'admin'])]
        #[Assert\Range(min: -90, max: 90, groups: ['estate', 'car', 'client', 'admin'])]
        public ?float $latitude = null,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[Assert\Type(type: 'numeric', groups: ['estate', 'car', 'client', 'admin'])]
        #[Assert\Positive(groups: ['estate', 'car', 'client', 'admin'])]
        public ?int $radius = null,
        #[Groups(['estate', 'client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\NotBlank(groups: ['estate', 'client', 'admin', 'create', 'update']),
                new Assert\Length(max: 255, groups: ['estate', 'client', 'admin', 'create', 'update']),
                new Assert\Type('string', groups: ['estate', 'client', 'admin', 'create', 'update']),
            ],
            groups: ['estate', 'client', 'admin', 'create', 'update']
        )]
        public ?array $infrastructures = null,
        #[Groups(['estate', 'client', 'admin', 'create', 'update'])]
        public ?int $roomCount = null,
        #[Groups(['estate', 'client', 'admin', 'create', 'update'])]
        public ?int $floorCount = null,
        #[Groups(['estate', 'client', 'admin', 'create', 'update'])]
        public ?int $floor = null,
        #[Groups(['estate', 'client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['estate', 'client', 'admin', 'create', 'update']),
                new Assert\Type('string', groups: ['estate', 'client', 'admin', 'create', 'update']),
            ],
            groups: ['estate', 'client', 'admin', 'create', 'update']
        )]
        public ?array $homeDetails = null,
        #[Groups(['estate', 'client', 'admin', 'create', 'update'])]
        #[Assert\All(
            constraints: [
                new Assert\Length(max: 255, groups: ['estate', 'client', 'admin', 'create', 'update']),
                new Assert\Type('string', groups: ['estate', 'client', 'admin', 'create', 'update']),
            ],
            groups: ['estate', 'client', 'admin', 'create', 'update']
        )]
        public ?array $buildingMaterials = null,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        public bool $count = false,
        #[Groups(['admin'])]
        public bool $cheap = false,
        #[Groups(['admin'])]
        public ?string $search = null,
        #[Groups(['car', 'client', 'admin', 'create', 'update'])]
        #[Assert\Positive(groups: ['car', 'client', 'admin', 'create', 'update'])]
        public ?int $manufacturingYear = null,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[Assert\Positive(groups: ['estate', 'car', 'client', 'admin'])]
        public int $page = 1,
        #[Groups(['estate', 'car', 'client', 'admin'])]
        #[Assert\Positive(groups: ['estate', 'car', 'client', 'admin'])]
        public int $perPage = Paginator::ITEMS_PER_PAGE,
        public ?array $excludeIds = null,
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

    #[Assert\Callback(groups: ['car', 'client', 'admin', 'create', 'update'])]
    public function validateManufacturingYear(ExecutionContextInterface $context): void
    {
        if (null === $this->manufacturingYear) {
            return;
        }

        $currentYear = (int) date('Y');
        if ($this->manufacturingYear < 1900 || $this->manufacturingYear > $currentYear) {
            $context->buildViolation("Manufacturing year must be between 1900 and $currentYear.")
                ->atPath('manufacturingYear')
                ->addViolation();
        }
    }
}
