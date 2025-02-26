<?php

namespace App\Entity;

use App\Repository\BankCardRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: BankCardRepository::class)]
#[Gedmo\SoftDeleteable]
class BankCard
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    protected ?string $number = null;

    #[ORM\Column(length: 255)]
    protected ?string $expiredMonth = null;

    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $expiredYear = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): self
    {
        $this->number = $number;

        return $this;
    }

    public function getExpiredMonth(): ?string
    {
        return $this->expiredMonth;
    }

    public function setExpiredMonth(?string $expiredMonth): self
    {
        $this->expiredMonth = $expiredMonth;

        return $this;
    }

    public function getExpiredYear(): ?string
    {
        return $this->expiredYear;
    }

    public function setExpiredYear(?string $expiredYear): self
    {
        $this->expiredYear = $expiredYear;

        return $this;
    }
}
