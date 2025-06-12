<?php

namespace App\Entity;

use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use App\Entity\UserTransaction;
use App\Repository\AnnouncementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: AnnouncementRepository::class)]
#[ORM\InheritanceType('SINGLE_TABLE')]
#[ORM\DiscriminatorColumn(name: 'discriminator', type: 'string')]
#[ORM\DiscriminatorMap([
    Announcement::TYPE_ESTATE => RealEstateAnnouncement::class,
    Announcement::TYPE_CAR => UserCarAnnouncement::class,
])]
#[Gedmo\SoftDeleteable]
abstract class Announcement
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
    public const TYPE_ESTATE = 'estate';
    public const TYPE_CAR = 'car';
    public const TYPES = [self::TYPE_ESTATE, self::TYPE_CAR];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255)]
    protected ?string $slug = null;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true])]
    protected ?array $price = null;

    #[ORM\Column(length: 10)]
    protected ?string $currency = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    protected ?array $images = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    protected ?array $videos = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    protected ?array $address = null;

    #[ORM\Column(type: 'point', nullable: true)]
    protected ?array $location = null;

    #[ORM\Column]
    protected ?int $views = 0;

    #[ORM\Column(nullable: true)]
    protected ?string $status = self::STATUS_CREATED;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    protected ?array $priceOptions = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    protected ?array $details = null;

    #[ORM\Column(type: 'text', nullable: true)]
    protected ?string $message = null;

    #[ORM\Column]
    protected bool $isReposition = false;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    protected ?\DateTimeImmutable $sendModerationAt = null;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    protected ?\DateTimeImmutable $expiredAt = null;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    protected ?\DateTimeImmutable $topExpiredAt = null;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    protected ?\DateTimeImmutable $stoppedAt = null;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    protected ?\DateTimeImmutable $payedAt = null;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    protected ?\DateTimeImmutable $acceptedAt = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'announcements')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'announcements')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?Category $category = null;

    #[ORM\ManyToOne(targetEntity: Service::class, inversedBy: 'announcements')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?Service $service = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'checkedAnnouncements')]
    protected ?User $moderator = null;

    #[ORM\OneToMany(targetEntity: AnnouncementHistory::class, mappedBy: 'announcement', orphanRemoval: true, cascade: ['remove'])]
    protected Collection $histories;

    #[ORM\OneToMany(targetEntity: AnnouncementAccess::class, mappedBy: 'announcement')]
    protected Collection $announcementAccesses;

    #[ORM\OneToMany(targetEntity: UserFavorite::class, mappedBy: 'announcement', orphanRemoval: true, cascade: ['remove'])]
    private Collection $favorites;

    #[ORM\OneToMany(targetEntity: UserTransaction::class, mappedBy: "announcement")]
    private Collection $transactions;

    protected bool $isFavorite = false;
    protected bool $hasUserAnnouncementAccess = false;

    public function __construct()
    {
        $this->histories = new ArrayCollection();
        $this->announcementAccesses = new ArrayCollection();
        $this->favorites = new ArrayCollection();
        $this->transactions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrice(): ?array
    {
        return $this->price;
    }

    public function setPrice(?array $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getImages(): ?array
    {
        return $this->images;
    }

    public function setImages(?array $images): static
    {
        $this->images = $images;

        return $this;
    }

    public function getVideos(): ?array
    {
        return $this->videos;
    }

    public function setVideos(?array $videos): static
    {
        $this->videos = $videos;

        return $this;
    }

    public function getAddress(): ?array
    {
        return $this->address;
    }

    public function setAddress(?array $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getViews(): ?int
    {
        return $this->views;
    }

    public function setViews(?int $views): static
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
            static::STATUS_CREATED => ['uz' => 'Yaratildi', 'ru' => 'Создано', 'uzc' => 'Created'],
            static::STATUS_ACCEPTED => ['uz' => 'Qabul qilindi', 'ru' => 'Принято', 'uzc' => 'Accepted'],
            static::STATUS_REJECTED => ['uz' => 'Qabul qilinmadi', 'ru' => 'Не принято', 'uzc' => 'Rejected'],
            static::STATUS_DELETED => ['uz' => 'O\'chirilgan', 'ru' => 'Удалено', 'uzc' => 'Deleted'],
            static::STATUS_SENT_TO_MODERATION => ['uz' => 'Moderatsiyaga yuborildi', 'ru' => 'Отправлено на модерацию', 'uzc' => 'Sent to moderation'],
            static::STATUS_ACTIVE => ['uz' => 'Faol', 'ru' => 'Активно', 'uzc' => 'Active'],
            static::STATUS_NOT_ACTIVE => ['uz' => 'Nofaol', 'ru' => 'Не активно', 'uzc' => 'Not active'],
            static::STATUS_EXPIRED => ['uz' => 'Muddati tugagan', 'ru' => 'Срок действия истек', 'uzc' => 'Expired'],
        };
    }

    public function setStatus(?string $status): static
    {
        $this->status = $status === self::STATUS_ACCEPTED && $this->acceptedAt !== null
            ? self::STATUS_ACTIVE
            : $status;

        return $this;
    }

    public function getPriceOptions(): ?array
    {
        return $this->priceOptions;
    }

    public function setPriceOptions(?array $priceOptions): static
    {
        $this->priceOptions = $priceOptions;

        return $this;
    }

    public function getDetails(): ?array
    {
        return $this->details;
    }

    public function setDetails(?array $details): static
    {
        $this->details = $details;

        return $this;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getCategory(): Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getService(): ?Service
    {
        return $this->service;
    }

    public function setService(?Service $service): static
    {
        $this->service = $service;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    abstract public function setSlug(?string $key): static;

    public function getModerator(): ?User
    {
        return $this->moderator;
    }

    public function setModerator(?User $moderator): static
    {
        $this->moderator = $moderator;

        return $this;
    }

    public function isReposition(): bool
    {
        return $this->isReposition;
    }

    public function setReposition(bool $isReposition): static
    {
        $this->isReposition = $isReposition;

        return $this;
    }

    public function getSendModerationAt(): ?\DateTimeImmutable
    {
        return $this->sendModerationAt;
    }

    public function setSendModerationAt(?\DateTimeImmutable $sendModerationAt): static
    {
        $this->sendModerationAt = $sendModerationAt;

        return $this;
    }

    public function getExpiredAt(): ?\DateTimeImmutable
    {
        return $this->expiredAt;
    }

    public function setExpiredAt(?\DateTimeImmutable $expiredAt): static
    {
        $this->expiredAt = $expiredAt;

        return $this;
    }

    public function getStoppedAt(): ?\DateTimeImmutable
    {
        return $this->stoppedAt;
    }

    public function setStoppedAt(?\DateTimeImmutable $stoppedAt): static
    {
        $this->stoppedAt = $stoppedAt;

        return $this;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(?string $currency): static
    {
        $this->currency = $currency;

        return $this;
    }

    public function getLocation(): ?array
    {
        return $this->location;
    }

    public function setLocation(?array $location): static
    {
        $this->location = $location;

        return $this;
    }

    public function getPayedAt(): ?\DateTimeImmutable
    {
        return $this->payedAt;
    }

    public function setPayedAt(?\DateTimeImmutable $payedAt): static
    {
        $this->payedAt = $payedAt;

        return $this;
    }

    public function getAcceptedAt(): ?\DateTimeImmutable
    {
        return $this->acceptedAt;
    }

    public function setAcceptedAt(?\DateTimeImmutable $acceptedAt): static
    {
        $this->acceptedAt = $acceptedAt;

        return $this;
    }

    public function getHistories(): Collection
    {
        return $this->histories;
    }

    public function isFavorite(): bool
    {
        return $this->isFavorite;
    }

    public function setFavorite(string|User $user): static
    {
        $this->isFavorite = $this->favorites->exists(function ($key, Userfavorite $favorite) use ($user) {
            return $user instanceof User && $favorite->getUser()->getId() === $user->getId();
        });

        return $this;
    }

    public function hasUserAnnouncementAccess(): bool
    {
        return $this->hasUserAnnouncementAccess;
    }

    public function setHasUserAnnouncementAccess(string|User $user): static
    {
        $this->hasUserAnnouncementAccess = $this->announcementAccesses->exists(function ($key, AnnouncementAccess $announcementAccess) use ($user) {
            return $user instanceof User
                ? $announcementAccess->getUser()->getId() === $user->getId()
                : $announcementAccess->getDeviceToken() === $user;
        });

        return $this;
    }

    public function getUserAnnouncementAccess(string|User $user): ?AnnouncementAccess
    {
        return $this->announcementAccesses
            ->filter(function (AnnouncementAccess $access) use ($user) {
                return $user instanceof User
                    ? $access->getUser()?->getId() === $user->getId()
                    : $access->getDeviceToken() === $user;
            })
            ->first() ?: null;
    }

    public function incrementView(?User $user = null): static
    {
        if (
            $user instanceof User &&
            ($user->getId() === $this->getUser()->getId() ||
                \in_array("ROLE_ADMIN", $user->getRoles(), true))
        ) {
            return $this;
        }

        $this->views += 1;

        return $this;
    }

    public function getAnnouncementAccesses(): Collection
    {
        return $this->announcementAccesses;
    }

    public function getType(): string
    {
        return match (true) {
            $this instanceof RealEstateAnnouncement => Announcement::TYPE_ESTATE,
            $this instanceof UserCarAnnouncement => Announcement::TYPE_CAR,
            default => 'unknown',
        };
    }

    public function getFavorites(): Collection
    {
        return $this->favorites;
    }

    public function getTopExpiredAt(): ?\DateTimeImmutable
    {
        return $this->topExpiredAt;
    }

    public function setTopExpiredAt(?\DateTimeImmutable $topExpiredAt): self
    {
        $this->topExpiredAt = $topExpiredAt;

        return $this;
    }

    public function getPercentage()
    {
        return $this->getHistories()->count()
            ? $this->getHistories()->last()?->getPercentage()
            : 0;
    }
}
