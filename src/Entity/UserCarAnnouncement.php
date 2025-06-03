<?php

namespace App\Entity;

use App\Entity\Announcement;
use App\Entity\UserCar;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class UserCarAnnouncement extends Announcement
{
    public const SLUG_KEY = 'A';
    
    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $fuelType = null;

    #[ORM\Column(nullable: true)]
    private ?float $engineSize = null;

    #[ORM\Column(nullable: true)]
    private ?string $engineType = null;

    #[ORM\Column(nullable: true)]
    private ?string $transmission = null;

    #[ORM\Column(nullable: true)]
    private ?string $bodyType = null;

    #[ORM\Column(nullable: true)]
    private ?int $manufacturingYear = null;

    #[ORM\Column(nullable: true)]
    private ?string $color = null;

    #[ORM\Column(nullable: true)]
    private ?string $state = null;

    #[ORM\Column(nullable: true)]
    private ?int $drivenKm = null;

    #[ORM\ManyToOne(targetEntity: UserCar::class, cascade: ['remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?UserCar $userCar = null;

    public function getFuelType(): ?array
    {
        return $this->fuelType;
    }

    public function setFuelType(?array $fuelType): self
    {
        $this->fuelType = $fuelType;

        return $this;
    }

    public function getEngineSize(): ?float
    {
        return $this->engineSize;
    }

    public function setEngineSize(?float $engineSize): self
    {
        $this->engineSize = $engineSize;

        return $this;
    }

    public function getEngineType(): ?string
    {
        return $this->engineType;
    }

    public function setEngineType(?string $engineType): self
    {
        $this->engineType = $engineType;

        return $this;
    }

    public function getTransmission(): ?string
    {
        return $this->transmission;
    }

    public function setTransmission(?string $transmission): self
    {
        $this->transmission = $transmission;

        return $this;
    }

    public function getBodyType(): ?string
    {
        return $this->bodyType;
    }

    public function setBodyType(?string $bodyType): self
    {
        $this->bodyType = $bodyType;

        return $this;
    }

    public function getManufacturingYear(): ?int
    {
        return $this->manufacturingYear;
    }

    public function setManufacturingYear(?int $manufacturingYear): self
    {
        $this->manufacturingYear = $manufacturingYear;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): self
    {
        $this->color = $color;

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): self
    {
        $this->state = $state;

        return $this;
    }

    public function getDrivenKm(): ?int
    {
        return $this->drivenKm;
    }

    public function setDrivenKm(?int $drivenKm): self
    {
        $this->drivenKm = $drivenKm;

        return $this;
    }

    public function setSlug(?string $key): Announcement
    {
        $this->slug = self::SLUG_KEY . $key . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);

        return $this;
    }

    public function getUserCar(): ?UserCar
    {
        return $this->userCar;
    }

    public function setUserCar(?UserCar $userCar): self
    {
        $this->userCar = $userCar;

        return $this;
    }
}
