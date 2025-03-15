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
    #[ORM\JoinColumn(nullable: true)]
    private ?Attribute $attribute = null;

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

    public function getAttribute(): ?Attribute
    {
        return $this->attribute;
    }

    public function setAttribute(?Attribute $attribute): self
    {
        $this->attribute = $attribute;

        return $this;
    }
}
