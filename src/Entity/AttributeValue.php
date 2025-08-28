<?php

namespace App\Entity;

use App\Repository\AttributeValueRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

// #[ORM\Entity(repositoryClass: AttributeValueRepository::class)]
class AttributeValue
{
    // use TimestampableEntity;

    // #[ORM\Id]
    // #[ORM\GeneratedValue]
    // #[ORM\Column]
    private ?int $id = null;

    // #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true])]
    private ?array $title = null;

    // #[ORM\ManyToOne(targetEntity: Attribute::class, inversedBy: 'attributeValues')]
    // #[ORM\JoinColumn(onDelete: 'CASCADE')]
    private ?Attribute $attribute = null;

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
