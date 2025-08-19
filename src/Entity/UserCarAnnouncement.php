<?php

namespace App\Entity;

use App\Dto\Announcement\AnnouncementAvgDto;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class UserCarAnnouncement extends Announcement
{
    public const FUEL_TYPE_GBASPG = 'ГБАСПГ';
    public const FUEL_TYPE_GBASNG = 'ГБАСНГ';
    public const FUEL_TYPE_DIESEL = 'Дизель';
    public const FUEL_TYPE_BENZIN = 'Бензин';
    public const FUEL_TYPE_ELECTRIC = 'Электро';
    public const AUTO_TYPE_BUS = 1;
    public const AUTO_TYPE_CAR = 2;
    public const AUTO_TYPE_TRAILER = 3;
    public const AUTO_TYPE_MOTORCYCLE = 4;
    public const AUTO_TYPE_ELECTRIC = 5;
    public const AUTO_TYPE_TRUCK = 6;
    public const AUTO_TYPE_MINIBUS = 7;
    public const AUTO_TYPE_SPECIAL = 8;
    public const AUTO_TYPE_OTHER = 9;
    public const AUTO_TYPE_CARGO_AND_PASSENGER = 10;
    public const AUTO_TYPE_SEMITRAILER = 11;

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
    private ?UserCar $userCar = null;

    public function getObject(): string
    {
        if (!$this->getUserCar()) {
            return '';
        }

        return "{$this->getUserCar()->getModel()} {$this->getUserCar()->getColor()}, {$this->getUserCar()->getManufacturingYear()}";
    }

    public function getFuelType(): ?array
    {
        return $this->fuelType;
    }

    public function setFuelType(?array $fuelType): static
    {
        $this->fuelType = $fuelType;

        return $this;
    }

    public function getEngineSize(): ?float
    {
        return $this->engineSize;
    }

    public function setEngineSize(?float $engineSize): static
    {
        $this->engineSize = $engineSize;

        return $this;
    }

    public function getEngineType(): ?string
    {
        return $this->engineType;
    }

    public function setEngineType(?string $engineType): static
    {
        $this->engineType = $engineType;

        return $this;
    }

    public function getTransmission(): ?string
    {
        return $this->transmission;
    }

    public function setTransmission(?string $transmission): static
    {
        $this->transmission = $transmission;

        return $this;
    }

    public function getBodyType(): ?string
    {
        return $this->bodyType;
    }

    public function setBodyType(?string $bodyType): static
    {
        $this->bodyType = $bodyType;

        return $this;
    }

    public function getManufacturingYear(): ?int
    {
        return $this->manufacturingYear;
    }

    public function setManufacturingYear(?int $manufacturingYear): static
    {
        $this->manufacturingYear = $manufacturingYear;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): static
    {
        $this->color = $color;

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): static
    {
        $this->state = $state;

        return $this;
    }

    public function getDrivenKm(): ?int
    {
        return $this->drivenKm;
    }

    public function setDrivenKm(?int $drivenKm): static
    {
        $this->drivenKm = $drivenKm;

        return $this;
    }

    public function getUserCar(): ?UserCar
    {
        return $this->userCar;
    }

    public function setUserCar(?UserCar $userCar): static
    {
        $this->userCar = $userCar;

        return $this;
    }

    public function getAvg(): float
    {
        return $this->avg;
    }

    public function setAvg(AnnouncementAvgDto $avg): self
    {
        if (!$avg->uca) {
            return $this;
        }

        $this->avg = round((($this->getPrice()['uzs'] - $avg->uca) / $avg->uca) * 100);

        return $this;
    }
}
