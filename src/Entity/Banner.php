<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampableTrait;
use App\Repository\BannerRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BannerRepository::class)]
#[ORM\Table(name: '`banner`')]
class Banner
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::JSONB)]
    private array $data = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getTitle(): ?string
    {
        return $this->data['title'] ?? null;
    }

    public function setTitle(?string $title): self
    {
        $this->data['title'] = $title;

        return $this;
    }

    public function getOrder(): ?int
    {
        return $this->data['order'] ?? null;
    }

    public function setOrder(?int $order): self
    {
        $this->data['order'] = $order;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->data['image'] ?? null;
    }

    public function setImage(?string $image): self
    {
        $this->data['image'] = $image;

        return $this;
    }

    public function getLink(): ?string
    {
        return $this->data['link'] ?? null;
    }

    public function setLink(?string $link): self
    {
        $this->data['link'] = $link;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->data['active'] ?? false;
    }

    public function setActive(?bool $active): self
    {
        $this->data['active'] = $active;

        return $this;
    }
}
