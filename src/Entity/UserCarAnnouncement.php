<?php

namespace App\Entity;

use App\Repository\UserCarAnnouncementRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: UserCarAnnouncementRepository::class)]
#[Gedmo\SoftDeleteable]
class UserCarAnnouncement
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
    private ?int $views = 0;

    #[ORM\Column(nullable: true)]
    private ?int $status = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $priceOptions = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
    private ?array $details = null;

    #[ORM\Column(type: 'json_unicode', nullable: true)]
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
}
