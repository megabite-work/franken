<?php

namespace App\Entity;

use App\Enum\DealType;
use App\Repository\AttributeCategoryDealTypeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AttributeCategoryDealTypeRepository::class)]
#[ORM\UniqueConstraint(
    name: 'unique_attribute_category_deal_type',
    fields: ['category', 'dealType', 'attribute']
)]
class AttributeCategoryDealType
{
    public const TYPE_MAIN = 'main';
    public const TYPE_ADDITIONAL = 'additional';
    public const TYPE_LOCATION = 'location';
    public const TYPE_PRICE = 'price';
    public const TYPES = [self::TYPE_MAIN, self::TYPE_ADDITIONAL, self::TYPE_LOCATION, self::TYPE_PRICE];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'attributeCategoryDealTypes')]
    #[ORM\JoinColumn(nullable: false)]
    private Category $category;

    #[ORM\Column(enumType: DealType::class)]
    private DealType $dealType;

    #[ORM\ManyToOne(targetEntity: Attribute::class, inversedBy: 'attributeCategoryDealTypes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Attribute $attribute;

    #[ORM\Column(nullable: true)]
    private ?int $position = null;

    #[ORM\Column(name: '`type`', nullable: true)]
    private ?string $type = null;

    #[ORM\Column(nullable: true)]
    private ?bool $isActive = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategory(): Category
    {
        return $this->category;
    }

    public function setCategory(Category $category): self
    {
        $this->category = $category;

        return $this;
    }

    public function getAttribute(): Attribute
    {
        return $this->attribute;
    }

    public function getAttributeId(): ?int
    {
        return $this->attribute?->getId();
    }

    public function getAttributeNameUz(): ?string
    {
        return $this->attribute?->getTitleUz();
    }

    public function getAttributeValuesImplodedTitlesUz(): ?string
    {
        return $this->attribute?->getAttributeValuesImplodedTitlesUz();
    }

    public function setAttribute(Attribute $attribute): self
    {
        $this->attribute = $attribute;

        return $this;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(?int $position): self
    {
        $this->position = $position;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getTypeName(): ?string
    {
        return match ($this->type) {
            self::TYPE_ADDITIONAL => "Qo'shimcha",
            self::TYPE_LOCATION => 'Joylashuv',
            self::TYPE_PRICE => 'Narx',
            self::TYPE_MAIN => 'Asosiy',
            default => null
        };
    }

    public function setType(?string $type): self
    {
        $this->type = $type;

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

    public function getDealType(): DealType
    {
        return $this->dealType;
    }

    public function setDealType(DealType $dealType): self
    {
        $this->dealType = $dealType;

        return $this;
    }
}
