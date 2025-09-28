<?php

namespace App\Entity;

use App\Enum\DealType;
use App\Enum\InputType;
use App\Repository\AttributeCategoryDealTypeRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: AttributeCategoryDealTypeRepository::class)]
#[ORM\UniqueConstraint(
    name: 'unique_attribute_category_deal_type',
    fields: ['category', 'dealType', 'attribute']
)]
class AttributeCategoryDealType
{
    use TimestampableEntity;

    public const VIEW_TYPE_MAIN = 'main';
    public const VIEW_TYPE_ADDITIONAL = 'additional';
    public const VIEW_TYPE_LOCATION = 'location';
    public const VIEW_TYPE_PRICE = 'price';
    public const VIEW_TYPES = [self::VIEW_TYPE_MAIN, self::VIEW_TYPE_ADDITIONAL, self::VIEW_TYPE_LOCATION, self::VIEW_TYPE_PRICE];
    public const TYPE_TEXT = 'text';
    public const TYPE_RADIO = 'radio';
    public const TYPE_NUMBER = 'number';
    public const TYPE_CHECKBOX = 'checkbox';
    public const TYPES = [self::TYPE_TEXT, self::TYPE_RADIO, self::TYPE_NUMBER, self::TYPE_CHECKBOX];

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

    #[ORM\Column(name: '`type`', enumType: InputType::class)]
    private InputType $type;

    #[ORM\Column]
    private ?string $viewType = null;

    #[ORM\Column(nullable: true)]
    private ?bool $isActive = false;

    #[ORM\Column(nullable: true)]
    private ?bool $isRequired = false;

    #[ORM\Column(nullable: true)]
    private ?bool $hasOtherField = false;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true], nullable: true)]
    private ?array $values = null;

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

    public function getTitle(): array
    {
        return $this->getAttribute()->getTitle();
    }

    public function getKey(): string
    {
        return $this->getAttribute()->getKey();
    }

    public function getAttributeId(): ?int
    {
        return $this->getAttribute()?->getId();
    }

    public function getAttributeNameUz(): ?string
    {
        return $this->getAttribute()?->getTitleUz();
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

    public function getType(): InputType
    {
        return $this->type;
    }

    public function setType(InputType $type): self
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

    public function getViewType(): ?string
    {
        return $this->viewType;
    }

    public function setViewType(?string $viewType): self
    {
        $this->viewType = $viewType;

        return $this;
    }

    public function getViewTypeName(): ?string
    {
        return match ($this->viewType) {
            self::VIEW_TYPE_ADDITIONAL => "Qo'shimcha",
            self::VIEW_TYPE_LOCATION => 'Joylashuv',
            self::VIEW_TYPE_PRICE => "Qo'shimcha shartlar",
            self::VIEW_TYPE_MAIN => 'Umumiy',
            default => null
        };
    }

    public function getValues(): ?array
    {
        return $this->values;
    }

    public function getValuesForClient(): ?array
    {
        return $this->values
            ? array_values(
                array_map(
                    fn(array $value) => $value['title'],
                    array_filter($this->values ?? [], fn(array $value) => isset($value['is_active']) && $value['is_active'] === true)
                )
            )
            : null;
    }

    public function getValuesForDashboard(): ?string
    {
        if ($this->values === null && $this->viewType === self::VIEW_TYPE_LOCATION) {
            return match ($this->category->getId()) {
                2, 3, 4, 5, 6 => "Ijtimoiy obyektlar\nBog'cha, Maktab, Oliygoh, Poliklinika, Kasalxona, Boshqa tibbiyot muassasalari\n\nTransport\nAvtobus bekati, Metro, Aeroport, Temir yo'l stansiyasi\n\nTijorat infratuzilmasi\nDehqon bozori, Qurilish mollari bozori, Boshqa ixtisoslashgan bozor, Savdo komplekslari\n\nKo'ngil ochar va hordiq markazlari\nTeatr va kinoteatrlar, Konsert zal, Park, Hayvonot bog'i, Sayilgohlar, Memoriy va tarixiy markazlar, Ko'ngil ochar komplekslar, Boshqa",
                default => null
            };
        }

        return $this->values
            ? implode(
                ', ',
                array_values(
                    array_map(
                        fn(array $value) => $value['title'],
                        array_filter($this->values ?? [], fn(array $value) => isset($value['is_active']) && $value['is_active'] === true)
                    )
                )
            )
            : null;
    }

    public function setValues(?array $values): self
    {
        $this->values = $values;

        return $this;
    }

    public function hasOtherField(): ?bool
    {
        return $this->hasOtherField;
    }

    public function setHasOtherField(?bool $hasOtherField): self
    {
        $this->hasOtherField = $hasOtherField;

        return $this;
    }

    public function isRequired(): ?bool
    {
        return $this->isRequired;
    }

    public function setIsRequired(?bool $isRequired): self
    {
        $this->isRequired = $isRequired;

        return $this;
    }
}
