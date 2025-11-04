<?php

namespace App\Entity;

use App\Dto\Announcement\AnnouncementAvgDto;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class RealEstateAnnouncement extends Announcement
{
    #[ORM\Column(nullable: true)]
    private ?float $area = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $surroundingObjects = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $infrastructures = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $additionalFacility = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $planningImage = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $locationDetails = null;

    #[ORM\Column(nullable: true)]
    private ?int $floorCount = null;

    #[ORM\Column(nullable: true)]
    private ?int $floor = null;

    #[ORM\Column(nullable: true)]
    private ?int $roomCount = null;

    #[ORM\Column(nullable: true)]
    private ?int $gateCount = null;

    #[ORM\Column(nullable: true)]
    private ?float $landArea = null;

    #[ORM\Column(nullable: true)]
    private ?string $bussinessType = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $buildingMaterials = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $buildingStyle = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $homeDetails = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $houseDetails = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $homePlan = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $equipment = null;

    #[ORM\ManyToOne(targetEntity: RealEstate::class)]
    private ?RealEstate $realEstate = null;

    public function getObject(): string
    {
        if (!$this->getRealEstate()) {
            return '';
        }

        $address = $this->getRealEstate()->getAddress();
        $region = $address['region'] ?? '';
        $district = $address['district'] ?? '';
        $street = $address['street'] ?? '';
        $home = $address['home'] ?? '';
        $flat = !empty($address['flat']) ? "/{$address['flat']}" : '';

        return "{$region}, {$district}, {$street} {$home}{$flat}";
    }

    public function getArea(): ?float
    {
        return $this->area;
    }

    public function setArea(?float $area): static
    {
        $this->area = $area;

        return $this;
    }

    public function getSurroundingObjects(): ?array
    {
        return $this->surroundingObjects;
    }

    public function setSurroundingObjects(?array $surroundingObjects): static
    {
        $this->surroundingObjects = $surroundingObjects;

        return $this;
    }

    public function getInfrastructures(): ?array
    {
        return $this->infrastructures;
    }

    public function setInfrastructures(?array $infrastructures): static
    {
        $this->infrastructures = $infrastructures;

        return $this;
    }

    public function getAdditionalFacility(): ?array
    {
        return $this->additionalFacility;
    }

    public function setAdditionalFacility(?array $additionalFacility): static
    {
        $this->additionalFacility = $additionalFacility;

        return $this;
    }

    public function getPlanningImage(): ?string
    {
        return $this->planningImage;
    }

    public function setPlanningImage(?string $planningImage): static
    {
        $this->planningImage = $planningImage;

        return $this;
    }

    public function getFloorCount(): ?int
    {
        return $this->floorCount;
    }

    public function setFloorCount(?int $floorCount): static
    {
        $this->floorCount = $floorCount;

        return $this;
    }

    public function getFloor(): ?int
    {
        return $this->floor;
    }

    public function setFloor(?int $floor): static
    {
        $this->floor = $floor;

        return $this;
    }

    public function getRoomCount(): ?int
    {
        return $this->roomCount;
    }

    public function setRoomCount(?int $roomCount): static
    {
        $this->roomCount = $roomCount;

        return $this;
    }

    public function getGateCount(): ?int
    {
        return $this->gateCount;
    }

    public function setGateCount(?int $gateCount): static
    {
        $this->gateCount = $gateCount;

        return $this;
    }

    public function getLandArea(): ?float
    {
        return $this->landArea;
    }

    public function setLandArea(?float $landArea): static
    {
        $this->landArea = $landArea;

        return $this;
    }

    public function getBussinessType(): ?string
    {
        return $this->bussinessType;
    }

    public function setBussinessType(?string $bussinessType): static
    {
        $this->bussinessType = $bussinessType;

        return $this;
    }

    public function getBuildingMaterials(): ?array
    {
        return $this->buildingMaterials;
    }

    public function setBuildingMaterials(?array $buildingMaterials): static
    {
        $this->buildingMaterials = $buildingMaterials;

        return $this;
    }

    public function getBuildingStyle(): ?array
    {
        return $this->buildingStyle;
    }

    public function setBuildingStyle(?array $buildingStyle): static
    {
        $this->buildingStyle = $buildingStyle;

        return $this;
    }

    public function getHomeDetails(): ?array
    {
        return $this->homeDetails;
    }

    public function setHomeDetails(?array $homeDetails): static
    {
        $this->homeDetails = $homeDetails;

        return $this;
    }

    public function getHomePlan(): ?array
    {
        return $this->homePlan;
    }

    public function setHomePlan(?array $homePlan): static
    {
        $this->homePlan = $homePlan;

        return $this;
    }

    public function getEquipment(): ?array
    {
        return $this->equipment;
    }

    public function setEquipment(?array $equipment): static
    {
        $this->equipment = $equipment;

        return $this;
    }

    public function getRealEstate(): ?RealEstate
    {
        return $this->realEstate;
    }

    public function setRealEstate(?RealEstate $realEstate): static
    {
        $this->realEstate = $realEstate;

        return $this;
    }

    public function getAvg(): float
    {
        return $this->avg;
    }

    public function setAvg(AnnouncementAvgDto $avg): self
    {
        if (!$avg->rea) {
            return $this;
        }

        $this->avg = round((($this->getPrice()['uzs'] - $avg->rea) / $avg->rea) * 100);

        return $this;
    }

    public function getHouseDetails(): ?array
    {
        return $this->houseDetails;
    }

    public function setHouseDetails(?array $houseDetails): self
    {
        $this->houseDetails = $houseDetails;

        return $this;
    }

    public function getLocationDetails(): ?string
    {
        return $this->locationDetails;
    }

    public function setLocationDetails(?string $locationDetails): self
    {
        $this->locationDetails = $locationDetails;

        return $this;
    }
}
