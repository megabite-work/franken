<?php

namespace App\Entity;

use App\Entity\AttributeCategoryDealType;
use App\Repository\AttributeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: AttributeRepository::class)]
class Attribute
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true])]
    private ?array $title = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $key = null;

    #[ORM\OneToMany(targetEntity: AttributeCategoryDealType::class, mappedBy: 'attribute', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $attributeCategoryDealTypes;

    public function __construct()
    {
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

    public function getAttributeCategoryDealTypes(): Collection
    {
        return $this->attributeCategoryDealTypes;
    }
}
