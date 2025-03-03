<?php

namespace App\Entity;

use App\Repository\AttributeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: AttributeRepository::class)]
#[Gedmo\SoftDeleteable]
class Attribute
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'json_unicode')]
    private ?array $title = null;

    #[ORM\Column(length: 255)]
    private ?string $key = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $type = null;

    #[ORM\Column(nullable: true)]
    private ?int $order = null;

    #[ORM\Column]
    private bool $hasOther = false;

    #[ORM\Column]
    private bool $hasComment = false;

    #[ORM\Column]
    private bool $isMultipleSelect = false;

    #[ORM\OneToMany(targetEntity: AttributeValue::class, mappedBy: 'attributes')]
    private Collection $attributeValues;

    #[ORM\ManyToMany(targetEntity: Category::class, inversedBy: 'attributes')]
    #[ORM\JoinTable(name: 'attribute_category')]
    private Collection $categories;

    public function __construct()
    {
        $this->attributeValues = new ArrayCollection();
        $this->categories = new ArrayCollection();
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

    public function getOrder(): ?int
    {
        return $this->order;
    }

    public function setOrder(?int $order): self
    {
        $this->order = $order;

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

    public function getCategories(): Collection
    {
        return $this->categories;
    }
    public function addCategory(Category $category): self
    {
        if (! $this->categories->contains($category)) {
            $this->categories->add($category);
        }

        return $this;
    }

    public function removeCategory(Category $category): void
    {
        if ($this->categories->contains($category)) {
            $this->categories->removeElement($category);
        }
    }
}
