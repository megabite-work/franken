<?php

namespace App\Entity;

use App\Repository\RealEstateAnnouncementRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: RealEstateAnnouncementRepository::class)]
#[Gedmo\SoftDeleteable]
class RealEstateAnnouncement
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $price = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $images = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $videos = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $address = null;

    #[ORM\Column(nullable: true)]
    private ?float $area = null;

    #[ORM\Column(nullable: true)]
    private ?int $views = 0;

    #[ORM\Column(nullable: true)]
    private ?int $status = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $surroundingObjects = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $priceOptions = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $details = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $infrastructures = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $additionalDetails = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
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

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $buildingMaterials = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $buildingStyle = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $homeDetails = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $homePlan = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $equipment = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'realEstateAnnouncements')]
    private User $user;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'realEstateAnnouncements')]
    private Category $category;

    #[ORM\ManyToOne(targetEntity: Service::class, inversedBy: 'realEstateAnnouncements')]
    private Service $service;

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

    public function getImages(): ?array
    {
        return $this->images;
    }

    public function setImages(?array $images): self
    {
        $this->images = $images;

        return $this;
    }

    public function getVideos(): ?array
    {
        return $this->videos;
    }

    public function setVideos(?array $videos): self
    {
        $this->videos = $videos;

        return $this;
    }

    public function getAddress(): ?array
    {
        return $this->address;
    }

    public function setAddress(?array $address): self
    {
        $this->address = $address;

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

    public function getViews(): ?int
    {
        return $this->views;
    }

    public function setViews(?int $views): self
    {
        $this->views = $views;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(?int $status): self
    {
        $this->status = $status;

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

    public function getPriceOptions(): ?array
    {
        return $this->priceOptions;
    }

    public function setPriceOptions(?array $priceOptions): self
    {
        $this->priceOptions = $priceOptions;

        return $this;
    }

    public function getDetails(): ?array
    {
        return $this->details;
    }

    public function setDetails(?array $details): self
    {
        $this->details = $details;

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

    public function getAdditionalDetails(): ?array
    {
        return $this->additionalDetails;
    }

    public function setAdditionalDetails(?array $additionalDetails): self
    {
        $this->additionalDetails = $additionalDetails;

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

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function getCategory(): Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): self
    {
        $this->category = $category;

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
}
