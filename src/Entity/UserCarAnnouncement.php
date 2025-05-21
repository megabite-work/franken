<?php

namespace App\Entity;

use App\Entity\AnnouncementPriceHistory;
use App\Entity\Category;
use App\Entity\Service;
use App\Entity\User;
use App\Repository\UserCarAnnouncementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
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
    private ?int $views = 0;

    #[ORM\Column(nullable: true)]
    private ?string $status = self::STATUS_CREATED;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $priceOptions = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $details = null;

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

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $message = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'userCarAnnouncements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: UserCar::class, cascade: ['remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?UserCar $userCar = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'userCarAnnouncements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Category $category = null;

    #[ORM\ManyToOne(targetEntity: Service::class, inversedBy: 'userCarAnnouncements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Service $service = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    private ?User $operator = null;

    #[ORM\OneToMany(targetEntity: AnnouncementPriceHistory::class, mappedBy: 'userCarAnnouncement', orphanRemoval: true, cascade: ['remove'])]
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

    public function getUserCar(): ?UserCar
    {
        return $this->userCar;
    }

    public function setUserCar(?UserCar $userCar): self
    {
        $this->userCar = $userCar;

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

    public function setPriceHistories(Collection $priceHistories): self
    {
        $this->priceHistories = $priceHistories;

        return $this;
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
