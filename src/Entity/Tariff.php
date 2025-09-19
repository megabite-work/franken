<?php

namespace App\Entity;

use App\Repository\TariffRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: TariffRepository::class)]
#[Gedmo\SoftDeleteable]
class Tariff
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    public const MONTHLY = 'month';
    public const YEARLY = 'year';
    public const DAILY = 'day';
    public const BILLING_CYCLES = [self::MONTHLY, self::YEARLY, self::DAILY];
    public const TYPE_BASE = 'base';
    public const TYPE_VIEW = 'view';
    public const TYPE_POST = 'post';
    public const TYPE_TOP = 'top';
    public const TYPE_FETCH_ESTATES = 'fetch_estates';
    public const TYPE_FETCH_CARS = 'fetch_cars';
    public const TYPES = [self::TYPE_VIEW, self::TYPE_POST, self::TYPE_TOP, self::TYPE_BASE];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $title = null;

    #[ORM\Column(name: '`limit`')]
    private ?int $limit = 0;

    #[ORM\Column]
    private ?float $price = 0;

    #[ORM\Column]
    private ?float $sale = 0;

    #[ORM\Column(name: '`type`')]
    private ?string $type = null;

    #[ORM\Column(nullable: true)]
    private ?string $billingCycle = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $expiresAt = null;

    #[ORM\Column]
    private ?bool $isActive = true;

    #[ORM\OneToMany(targetEntity: UserTransaction::class, mappedBy: 'tariff')]
    private Collection $transactions;

    public function __construct()
    {
        $this->transactions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?array
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = ['uz' => $title, 'ru' => $title, 'uzc' => $title];

        return $this;
    }

    public function getLimit(): ?int
    {
        return $this->limit;
    }

    public function setLimit(?int $limit): self
    {
        $this->limit = $limit;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function getTotalPrice(): float
    {
        return round($this->getPrice() * ((100 - $this->getSale()) / 100), 2);
    }

    public function setPrice(?float $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function getBillingCycle(): ?string
    {
        return $this->billingCycle;
    }

    public function getBillingCycleName(): array
    {
        return match ($this->billingCycle) {
            self::MONTHLY => ['uz' => 'oy', 'ru' => 'месяц', 'uzc' => 'ой'],
            self::YEARLY => ['uz' => 'yil', 'ru' => 'год', 'uzc' => 'йил'],
            default => ['uz' => 'kun', 'ru' => 'день', 'uzc' => 'кун'],
        };
    }

    public function setBillingCycle(?string $billingCycle): self
    {
        $this->billingCycle = $billingCycle;

        return $this;
    }

    public function getSale(): ?float
    {
        return $this->sale;
    }

    public function setSale(?float $sale): self
    {
        $this->sale = $sale;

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

    public function getExpiresAt(): ?\DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function setExpiresAt(?string $expiresAt): self
    {
        $this->expiresAt = $expiresAt ? (new \DateTimeImmutable($expiresAt))->setTime(23, 59, 59) : null;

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

    public function getTransactions(): Collection
    {
        return $this->transactions;
    }
}
