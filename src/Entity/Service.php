<?php

namespace App\Entity;

use App\Enum\AnnouncementType;
use App\Repository\ServiceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: ServiceRepository::class)]
#[Gedmo\SoftDeleteable]
class Service
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    public const TYPE_MANAGEMENT = 'management';
    public const TYPE_SALE = 'sale';
    public const TYPES = [self::TYPE_MANAGEMENT, self::TYPE_SALE];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true])]
    private ?array $title = null;

    #[ORM\Column(nullable: true)]
    private ?float $price = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $priceOption = null;

    #[ORM\Column(nullable: true)]
    private ?string $image = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $description = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    #[ORM\Column]
    private ?bool $isActive = false;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $key = null;

    #[ORM\Column(nullable: true, name: '`sort`')]
    private ?int $sort = null;

    #[ORM\Column(enumType: AnnouncementType::class)]
    private ?AnnouncementType $announcementType = null;

    #[ORM\OneToMany(targetEntity: ServiceRequestItem::class, mappedBy: 'service')]
    private Collection $requestItems;

    public function __construct()
    {
        $this->requestItems = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?array
    {
        return $this->title;
    }

    public function setTitle(?array $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function getPriceOption(): ?string
    {
        return $this->priceOption;
    }

    public function setPriceOption(?string $priceOption): self
    {
        $this->priceOption = $priceOption;

        return $this;
    }

    public function setPrice(?float $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): self
    {
        $this->image = $image;

        return $this;
    }

    public function getDescription(): ?array
    {
        return $this->description;
    }

    public function setDescription(?array $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getTypeName(): ?string
    {
        return match ($this->type) {
            self::TYPE_MANAGEMENT => 'Boshqarish va saqlash',
            self::TYPE_SALE => 'Sotuvga tayyorlash',
            default => null,
        };
    }

    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getKey(): ?string
    {
        return $this->key;
    }

    public function setKey(?string $key): self
    {
        $this->key = $key;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(?bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function getSort(): ?int
    {
        return $this->sort;
    }

    public function setSort(?int $sort): self
    {
        $this->sort = $sort;

        return $this;
    }

    public function getAnnouncementType(): ?AnnouncementType
    {
        return $this->announcementType;
    }

    public function setAnnouncementType(?AnnouncementType $announcementType): self
    {
        $this->announcementType = $announcementType;

        return $this;
    }

    public function getRequestItems(): Collection
    {
        return $this->requestItems;
    }
}
