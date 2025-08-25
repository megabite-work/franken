<?php

namespace App\Entity;

use App\Enum\UserDefaultCount;
use App\Repository\BonusRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: BonusRepository::class)]
class Bonus
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?string $title = null;

    #[ORM\Column(enumType: UserDefaultCount::class, unique: true)]
    private ?UserDefaultCount $key = null;

    #[ORM\Column]
    private ?string $value = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getKey(): ?UserDefaultCount
    {
        return $this->key;
    }

    public function setKey(?UserDefaultCount $key): self
    {
        $this->key = $key;

        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): self
    {
        $this->value = $value;

        return $this;
    }
}
