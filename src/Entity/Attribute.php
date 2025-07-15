<?php

namespace App\Entity;

use App\Repository\AttributeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: AttributeRepository::class)]
class Attribute
{
    use TimestampableEntity;

    public const TYPE_TEXT = 'text';
    public const TYPE_SELECT = 'select';
    public const TYPE_NUMBER = 'number';
    public const TYPE_DATE = 'date';
    public const TYPE_CHECKBOX = 'checkbox';
    public const TYPES = [
        self::TYPE_TEXT,
        self::TYPE_SELECT,
        self::TYPE_NUMBER,
        self::TYPE_DATE,
        self::TYPE_CHECKBOX,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true])]
    private ?array $title = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $key = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $type = null;

    #[ORM\Column]
    private bool $hasOther = false;

    #[ORM\Column]
    private bool $hasComment = false;

    #[ORM\Column]
    private bool $isMultipleSelect = false;

    #[ORM\OneToMany(targetEntity: AttributeValue::class, mappedBy: 'attribute', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $attributeValues;

    #[ORM\OneToMany(targetEntity: AttributeCategoryDealType::class, mappedBy: 'attribute', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $attributeCategoryDealTypes;

    public function __construct()
    {
        $this->attributeValues = new ArrayCollection();
        $this->attributeCategoryDealTypes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?array
    {
        return $this->title;
    }

    public function getTitleUz(): string
    {
        return $this->getTitle()['uz'];
    }

    public function setTitle(?array $title): self
    {
        $this->title = $title;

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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getHasOther(): bool
    {
        return $this->hasOther;
    }

    public function setHasOther(bool $hasOther): self
    {
        $this->hasOther = $hasOther;

        return $this;
    }

    public function getHasComment(): bool
    {
        return $this->hasComment;
    }

    public function setHasComment(bool $hasComment): self
    {
        $this->hasComment = $hasComment;

        return $this;
    }

    public function getIsMultipleSelect(): bool
    {
        return $this->isMultipleSelect;
    }

    public function setIsMultipleSelect(bool $isMultipleSelect): self
    {
        $this->isMultipleSelect = $isMultipleSelect;

        return $this;
    }

    public function getAttributeValues(): Collection
    {
        return $this->attributeValues;
    }

    public function getAttributeValuesImplodedTitlesUz(): string
    {
        return join(', ', $this->attributeValues
            ->map(fn(AttributeValue $attributeValue) => $attributeValue->getTitle()['uz'])
            ->toArray());
    }

    public function getAttributeCategoryDealTypes(): Collection
    {
        return $this->attributeCategoryDealTypes;
    }
}
