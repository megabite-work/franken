<?php

namespace App\Entity;

use App\Repository\RealEstateAnnouncementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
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

    public const STATUS_CREATED = 'created';
    public const STATUS_SENT_TO_MODERATION = 'sent_to_moderation';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_DELETED = 'deleted';
    public const STATUS_NOT_ACTIVE = 'not_active';
    public const STATUS_EXPIRED = 'expired';
    public const STATUSES = [
        self::STATUS_CREATED,
        self::STATUS_SENT_TO_MODERATION,
        self::STATUS_ACCEPTED,
        self::STATUS_REJECTED,
        self::STATUS_ACTIVE,
        self::STATUS_DELETED,
        self::STATUS_NOT_ACTIVE,
        self::STATUS_EXPIRED,
    ];
    public const VIEW_CONTACT_SERVICE_KEY = 'ACV';
    public const DEFAULT_EXPIRED_DAYS = 10;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true])]
    private ?array $price = null;

    #[ORM\Column(length: 10)]
    private ?string $currency = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $images = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $videos = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $address = null;

    #[ORM\Column(type: 'point', nullable: true)]
    private ?array $location = null;

    #[ORM\Column(nullable: true)]
    private ?float $area = null;

    #[ORM\Column(nullable: true)]
    private ?int $views = 0;

    #[ORM\Column(nullable: true)]
    private ?string $status = self::STATUS_CREATED;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $surroundingObjects = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $priceOptions = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $details = null;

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

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $message = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'realEstateAnnouncements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: RealEstate::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?RealEstate $realEstate = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'realEstateAnnouncements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Category $category = null;

    #[ORM\ManyToOne(targetEntity: Service::class, inversedBy: 'realEstateAnnouncements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Service $service = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    private ?User $operator = null;

    #[ORM\OneToMany(targetEntity: AnnouncementPriceHistory::class, mappedBy: 'realEstateAnnouncement', orphanRemoval: true, cascade: ['remove'])]
    private Collection $priceHistories;

    #[ORM\Column]
    private bool $isReposition = false;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    private ?\DateTimeImmutable $sendModerationAt = null;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    private ?\DateTimeImmutable $expiredAt = null;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    private ?\DateTimeImmutable $stoppedAt = null;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    private ?\DateTimeImmutable $payedAt = null;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    private ?\DateTimeImmutable $acceptedAt = null;

    private bool $isFavorite = false;
    private bool $hasUserAnnouncementAccess = false;

    public function __construct()
    {
        $this->priceHistories = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrice(): ?array
    {
        return $this->price;
    }

    public function setPrice(?array $price): self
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

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getStatusName(): ?array
    {
        return match ($this->status) {
            self::STATUS_CREATED => ['uz' => 'Yaratildi', 'ru' => 'Создано', 'uzc' => 'Created'],
            self::STATUS_ACCEPTED => ['uz' => 'Qabul qilindi', 'ru' => 'Принято', 'uzc' => 'Accepted'],
            self::STATUS_REJECTED => ['uz' => 'Qabul qilinmadi', 'ru' => 'Не принято', 'uzc' => 'Rejected'],
            self::STATUS_DELETED => ['uz' => 'O\'chirilgan', 'ru' => 'Удалено', 'uzc' => 'Deleted'],
            self::STATUS_SENT_TO_MODERATION => ['uz' => 'Moderatsiyaga yuborildi', 'ru' => 'Отправлено на модерацию', 'uzc' => 'Sent to moderation'],
            self::STATUS_ACTIVE => ['uz' => 'Faol', 'ru' => 'Активно', 'uzc' => 'Active'],
            self::STATUS_NOT_ACTIVE => ['uz' => 'Nofaol', 'ru' => 'Не активно', 'uzc' => 'Not active'],
            self::STATUS_EXPIRED => ['uz' => 'Muddati tugagan', 'ru' => 'Срок действия истек', 'uzc' => 'Expired'],
        };
    }

    public function setStatus(?string $status): self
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getOperator(): ?User
    {
        return $this->operator;
    }

    public function setOperator(?User $operator): self
    {
        $this->operator = $operator;

        return $this;
    }

    public function getIsReposition(): bool
    {
        return $this->isReposition;
    }

    public function setIsReposition(bool $isReposition): self
    {
        $this->isReposition = $isReposition;

        return $this;
    }

    public function getSendModerationAt(): ?\DateTimeImmutable
    {
        return $this->sendModerationAt;
    }

    public function setSendModerationAt(?\DateTimeImmutable $sendModerationAt): self
    {
        $this->sendModerationAt = $sendModerationAt;

        return $this;
    }

    public function getExpiredAt(): ?\DateTimeImmutable
    {
        return $this->expiredAt;
    }

    public function setExpiredAt(?\DateTimeImmutable $expiredAt): self
    {
        $this->expiredAt = $expiredAt;

        return $this;
    }

    public function getStoppedAt(): ?\DateTimeImmutable
    {
        return $this->stoppedAt;
    }

    public function setStoppedAt(?\DateTimeImmutable $stoppedAt): self
    {
        $this->stoppedAt = $stoppedAt;

        return $this;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): self
    {
        $this->message = $message;

        return $this;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(?string $currency): self
    {
        $this->currency = $currency;

        return $this;
    }

    public function getLocation(): ?array
    {
        return $this->location;
    }

    public function setLocation(?array $location): self
    {
        $this->location = $location;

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

    public function getPayedAt(): ?\DateTimeImmutable
    {
        return $this->payedAt;
    }

    public function setPayedAt(?\DateTimeImmutable $payedAt): self
    {
        $this->payedAt = $payedAt;

        return $this;
    }

    public function getAcceptedAt(): ?\DateTimeImmutable
    {
        return $this->acceptedAt;
    }

    public function setAcceptedAt(?\DateTimeImmutable $acceptedAt): self
    {
        $this->acceptedAt = $acceptedAt;

        return $this;
    }

    public function getPriceHistories(): Collection
    {
        return $this->priceHistories;
    }

    public function isFavorite(): bool
    {
        return $this->isFavorite;
    }

    public function setIsFavorite(bool $isFavorite): self
    {
        $this->isFavorite = $isFavorite;

        return $this;
    }

    public function hasUserAnnouncementAccess(): bool
    {
        return $this->hasUserAnnouncementAccess;
    }

    public function setHasUserAnnouncementAccess(bool $hasUserAnnouncementAccess): self
    {
        $this->hasUserAnnouncementAccess = $hasUserAnnouncementAccess;

        return $this;
    }
}
