<?php

namespace App\Entity;

use App\Repository\PartnerServiceRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: PartnerServiceRepository::class)]
class PartnerService
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?float $price = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $priceOption = null;

    #[ORM\ManyToOne(targetEntity: Partner::class, inversedBy: 'partnerServices')]
    private ?Partner $partner = null;

    #[ORM\ManyToOne(targetEntity: Service::class)]
    private ?Service $service = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function getPriceOption(): ?string
    {
        return $this->priceOption;
    }

    public function setPriceOption(?string $priceOption): self
    {
        $this->priceOption = $priceOption;

        return $this;
    }

    public function getService(): ?Service
    {
        return $this->service;
    }

    public function setService(?Service $service): self
    {
        $this->service = $service;

        return $this;
    }

    public function getPartner(): ?Partner
    {
        return $this->partner;
    }

    public function setPartner(?Partner $partner): self
    {
        $this->partner = $partner;

        return $this;
    }
}
