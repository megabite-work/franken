<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Tariff;
use App\Entity\User;
use App\Repository\UserTariffRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: UserTariffRepository::class)]
class UserTariff
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: "userTariffs")]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Tariff::class, inversedBy: "userTariffs")]
    private ?Tariff $tariff = null;

    #[ORM\Column]
    private int $used = 0;

    #[ORM\Column]
    private int $dailyUsed = 0;

    #[ORM\Column]
    private int $limit = 0;

    #[ORM\Column(type: "datetime_immutable")]
    private \DateTimeImmutable $startedAt;

    #[ORM\Column(type: "datetime_immutable")]
    private \DateTimeImmutable $expiresAt;

    public function __construct()
    {
        $this->startedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function getTariff(): ?Tariff
    {
        return $this->tariff;
    }

    public function setTariff(?Tariff $tariff): self
    {
        $this->tariff = $tariff;

        return $this;
    }

    public function getUsed(): int
    {
        return $this->used;
    }

    public function setUsed(int $used): self
    {
        $this->used = $used;

        return $this;
    }

    public function getLimit(): int
    {
        return $this->limit;
    }

    public function setLimit(int $limit): self
    {
        $this->limit = $limit;

        return $this;
    }

    public function getStartedAt(): \DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function setStartedAt(\DateTimeImmutable $startedAt): self
    {
        $this->startedAt = $startedAt;

        return $this;
    }

    public function getExpiresAt(): \DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function setExpiresAt(\DateTimeImmutable $expiresAt): self
    {
        $this->expiresAt = $expiresAt;

        return $this;
    }

    public function getDailyUsed(): int
    {
        return $this->dailyUsed;
    }

    public function setDailyUsed(int $dailyUsed): self
    {
        $this->dailyUsed = $dailyUsed;

        return $this;
    }
}
