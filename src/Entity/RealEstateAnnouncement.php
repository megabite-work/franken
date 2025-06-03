<?php

namespace App\Entity;

use App\Entity\Announcement;
use App\Entity\RealEstate;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class RealEstateAnnouncement extends Announcement
{
    public const SLUG_KEY = 'M';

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
    private ?array $homePlan = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $equipment = null;

    #[ORM\ManyToOne(targetEntity: RealEstate::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?RealEstate $realEstate = null;

    public function setSlug(?string $key): Announcement
    {
        $this->slug = self::SLUG_KEY . $key . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);

        return $this;
    }

    public function getArea(): ?float
    {
        return $this->area;
    }

    public function setArea(?float $area): self
    {
        $this->area = $area;

        return $this;
    }

    public function getSurroundingObjects(): ?array
    {
        return $this->surroundingObjects;
    }

    public function setSurroundingObjects(?array $surroundingObjects): self
    {
        $this->surroundingObjects = $surroundingObjects;

        return $this;
    }

    public function getInfrastructures(): ?array
    {
        return $this->infrastructures;
    }

    public function setInfrastructures(?array $infrastructures): self
    {
        $this->infrastructures = $infrastructures;

        return $this;
    }

    public function getAdditionalFacility(): ?array
    {
        return $this->additionalFacility;
    }

    public function setAdditionalFacility(?array $additionalFacility): self
    {
        $this->additionalFacility = $additionalFacility;

        return $this;
    }

    public function getPlanningImage(): ?string
    {
        return $this->planningImage;
    }

    public function setPlanningImage(?string $planningImage): self
    {
        $this->planningImage = $planningImage;

        return $this;
    }

    public function getFloorCount(): ?int
    {
        return $this->floorCount;
    }

    public function setFloorCount(?int $floorCount): self
    {
        $this->floorCount = $floorCount;

        return $this;
    }

    public function getFloor(): ?int
    {
        return $this->floor;
    }

    public function setFloor(?int $floor): self
    {
        $this->floor = $floor;

        return $this;
    }

    public function getRoomCount(): ?int
    {
        return $this->roomCount;
    }

    public function setRoomCount(?int $roomCount): self
    {
        $this->roomCount = $roomCount;

        return $this;
    }

    public function getGateCount(): ?int
    {
        return $this->gateCount;
    }

    public function setGateCount(?int $gateCount): self
    {
        $this->gateCount = $gateCount;

        return $this;
    }

    public function getLandArea(): ?float
    {
        return $this->landArea;
    }

    public function setLandArea(?float $landArea): self
    {
        $this->landArea = $landArea;

        return $this;
    }

    public function getBussinessType(): ?string
    {
        return $this->bussinessType;
    }

    public function setBussinessType(?string $bussinessType): self
    {
        $this->bussinessType = $bussinessType;

        return $this;
    }

    public function getBuildingMaterials(): ?array
    {
        return $this->buildingMaterials;
    }

    public function setBuildingMaterials(?array $buildingMaterials): self
    {
        $this->buildingMaterials = $buildingMaterials;

        return $this;
    }

    public function getBuildingStyle(): ?array
    {
        return $this->buildingStyle;
    }

    public function setBuildingStyle(?array $buildingStyle): self
    {
        $this->buildingStyle = $buildingStyle;

        return $this;
    }

    public function getHomeDetails(): ?array
    {
        return $this->homeDetails;
    }

    public function setHomeDetails(?array $homeDetails): self
    {
        $this->homeDetails = $homeDetails;

        return $this;
    }

    public function getHomePlan(): ?array
    {
        return $this->homePlan;
    }

    public function setHomePlan(?array $homePlan): self
    {
        $this->homePlan = $homePlan;

        return $this;
    }

    public function getEquipment(): ?array
    {
        return $this->equipment;
    }

    public function setEquipment(?array $equipment): self
    {
        $this->equipment = $equipment;

        return $this;
    }

    public function getRealEstate(): ?RealEstate
    {
        return $this->realEstate;
    }

    public function setRealEstate(?RealEstate $realEstate): self
    {
        $this->realEstate = $realEstate;

        return $this;
    }
}
