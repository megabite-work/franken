<?php

namespace App\Entity;

use App\Entity\Category;
use App\Enum\DealType;
use App\Repository\CategoryDealTypeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategoryDealTypeRepository::class)]
class CategoryDealType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Category::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Category $category;

    #[ORM\Column(enumType: DealType::class)]
    private DealType $dealType;

    #[ORM\Column]
    private ?bool $isActive = false;

    private ?int $announcementCount = null;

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

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setActive(?bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function getAnnouncementCount(): ?int
    {
        return $this->announcementCount;
    }

    public function setAnnouncementCount(?int $announcementCount): self
    {
        $this->announcementCount = $announcementCount;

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
