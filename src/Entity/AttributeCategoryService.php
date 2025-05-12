<?php

namespace App\Entity;

use App\Entity\Attribute;
use App\Entity\Category;
use App\Entity\Service;
use App\Repository\AttributeCategoryServiceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AttributeCategoryServiceRepository::class)]
#[ORM\UniqueConstraint(
    name: "unique_attribute_category_service",
    fields: ["category", "service", "attribute"]
)]
class AttributeCategoryService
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

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: "attributeCategoryServices")]
    #[ORM\JoinColumn(nullable: false)]
    private Category $category;

    #[ORM\ManyToOne(targetEntity: Service::class, inversedBy: "attributeCategoryServices")]
    #[ORM\JoinColumn(nullable: false)]
    private Service $service;

    #[ORM\ManyToOne(targetEntity: Attribute::class, inversedBy: "attributeCategoryServices")]
    #[ORM\JoinColumn(nullable: false)]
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

    public function getService(): Service
    {
        return $this->service;
    }

    public function setService(Service $service): self
    {
        $this->service = $service;

        return $this;
    }

    public function getAttribute(): Attribute
    {
        return $this->attribute;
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

    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getIsActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(?bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }
}
