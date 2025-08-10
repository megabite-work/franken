<?php

namespace App\Entity;

use App\Repository\PartnerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PartnerRepository::class)]
class Partner extends AbstractUser
{
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $login = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fullName = null;

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $isActive = true;

    #[ORM\Column(nullable: true)]
    private ?float $commission = 0;

    #[ORM\OneToMany(targetEntity: ServiceRequestItem::class, mappedBy: 'partner')]
    private Collection $serviceRequestItems;

    #[ORM\OneToMany(targetEntity: PartnerService::class, mappedBy: 'partner')]
    private Collection $partnerServices;

    public function __construct()
    {
        $this->serviceRequestItems = new ArrayCollection();
        $this->partnerServices = new ArrayCollection();
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(?string $login): static
    {
        $this->login = $login;

        return $this;
    }

    public function getUserIdentifier(): string
    {
        if (!$this->login) {
            throw new \LogicException('User has no login set.');
        }

        return $this->login;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(?string $fullName): static
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getServiceRequestItems(): Collection
    {
        return $this->serviceRequestItems;
    }

    public function getPartnerServices(): Collection
    {
        return $this->partnerServices;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(?bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function getPartnerAcceptedServiceRequestItemCount(): ?int
    {
        return $this
            ->getServiceRequestItems()
            ->filter(
                fn (ServiceRequestItem $item) => ServiceRequestItem::STATUS_ACCEPTED === $item->getStatus()
            )->count();
    }

    public function getPartnerRejectedServiceRequestItemCount(): ?int
    {
        return $this
            ->getServiceRequestItems()
            ->filter(
                fn (ServiceRequestItem $item) => ServiceRequestItem::STATUS_REJECTED === $item->getStatus()
            )->count();
    }

    public function getPartnerServiceRequestItemCount(): ?int
    {
        return $this
            ->getServiceRequestItems()
            ->count();
    }

    public function getPartnerSummServiceRequestItem(): ?float
    {
        return $this
            ->getServiceRequestItems()
            ->filter(
                fn (ServiceRequestItem $item) => ServiceRequestItem::STATUS_PAYED === $item->getStatus()
            )
            ->reduce(fn (float $acc, ServiceRequestItem $item) => $acc + ($item->getPrice() ?? 0), 0);
    }

    public function getPartnerCommissionServiceRequestItem(): ?float
    {
        return round($this->getPartnerSummServiceRequestItem() * ($this->commission / 100), 2);
    }

    public function getCommission(): ?float
    {
        return $this->commission;
    }

    public function setCommission(?float $commission): static
    {
        $this->commission = $commission;

        return $this;
    }
}
