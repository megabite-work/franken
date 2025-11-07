<?php

namespace App\Entity;

use App\Enum\AnnouncementType;
use App\Enum\DealType;
use App\Repository\AnnouncementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: AnnouncementRepository::class)]
#[ORM\InheritanceType('SINGLE_TABLE')]
#[ORM\DiscriminatorColumn(name: 'discriminator', type: 'string')]
#[ORM\DiscriminatorMap([
    AnnouncementType::ESTATE->value => RealEstateAnnouncement::class,
    AnnouncementType::CAR->value => UserCarAnnouncement::class,
])]
#[Gedmo\SoftDeleteable]
abstract class Announcement
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    public const STATUS_CREATED = 'created';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_DELETED = 'deleted';
    public const STATUS_NOT_ACTIVE = 'not_active';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_SENT_TO_MODERATION = 'sent_to_moderation';
    public const STATUS_REJECTED = 'rejected';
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

    #[ORM\Column(options: ['default' => false])]
    protected ?bool $isFrozen = false;

    #[ORM\Column(nullable: true)]
    protected ?string $status = self::STATUS_CREATED;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    protected ?array $priceOptions = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    protected ?array $details = null;

    #[ORM\Column(type: 'text', nullable: true)]
    protected ?string $message = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    protected ?\DateTimeImmutable $sendModerationAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    protected ?\DateTimeImmutable $expiredAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    protected ?\DateTimeImmutable $topExpiredAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    protected ?\DateTimeImmutable $stoppedAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    protected ?\DateTimeImmutable $payedAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    protected ?\DateTimeImmutable $acceptedAt = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'announcements')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'announcements')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?Category $category = null;

    #[ORM\Column(enumType: DealType::class)]
    private DealType $dealType;

    #[ORM\OneToMany(targetEntity: ModerationHistory::class, mappedBy: 'announcement')]
    protected ?Collection $moderationHistories = null;

    #[ORM\OneToMany(targetEntity: AnnouncementHistory::class, mappedBy: 'announcement', orphanRemoval: true, cascade: ['remove'])]
    #[ORM\OrderBy(['id' => 'DESC'])]
    protected Collection $histories;

    #[ORM\OneToMany(targetEntity: AnnouncementAccess::class, mappedBy: 'announcement')]
    protected Collection $announcementAccesses;

    #[ORM\OneToMany(targetEntity: UserFavorite::class, mappedBy: 'announcement', orphanRemoval: true, cascade: ['remove'])]
    private Collection $favorites;

    #[ORM\OneToMany(targetEntity: UserTransaction::class, mappedBy: 'announcement')]
    private Collection $transactions;

    protected float $avg = 0;
    protected bool $isFavorite = false;
    protected bool $hasUserAnnouncementAccess = false;

    public function __construct()
    {
        $this->histories = new ArrayCollection();
        $this->announcementAccesses = new ArrayCollection();
        $this->favorites = new ArrayCollection();
        $this->transactions = new ArrayCollection();
        $this->moderationHistories = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    abstract public function getObject(): string;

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

    public function getRegion(): ?string
    {
        return $this->address['region'] ?? null;
    }

    public function getDistrict(): ?string
    {
        return $this->address['district'] ?? null;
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

    public function getStatusName(): ?string
    {
        $add = null;
        if ($this->status === static::STATUS_SENT_TO_MODERATION) {
            $lastModeration = $this->moderationHistories->last();
            if ($lastModeration) {
                $add = match (true) {
                    $lastModeration->getStatus() === ModerationHistory::STATUS_ACCEPTED && $this->expiredAt > new \DateTimeImmutable() => '(Joriy)',
                    $this->moderationHistories->count() >= 3 && $this->expiredAt < new \DateTimeImmutable() && $lastModeration->getStatus() === ModerationHistory::STATUS_REJECTED => '(Qayta - Rad qilingan)',
                    $this->expiredAt < new \DateTimeImmutable() => '(Qayta)',
                    $lastModeration->getStatus() === ModerationHistory::STATUS_REJECTED => '(Birlamchi - Rad qilingan)',
                    default => 'Birlamchi',
                };
            }
        }

        $status = match ($this->status) {
            static::STATUS_ACCEPTED => 'Qabul qilindi',
            static::STATUS_REJECTED => 'Qabul qilinmadi',
            static::STATUS_DELETED => "O'chirilgan",
            static::STATUS_SENT_TO_MODERATION => 'Moderatsiyada',
            static::STATUS_ACTIVE => 'Aktiv',
            static::STATUS_NOT_ACTIVE => 'Nofaol',
            static::STATUS_EXPIRED => 'Muddati tugagan',
            default => 'Qoralamada',
        };

        return "$status\n$add";
    }

    public function isActive(): ?bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function setStatus(?string $status): static
    {
        $this->status = self::STATUS_ACCEPTED === $status && null !== $this->acceptedAt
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(DealType $dealType): static
    {
        $key = $this->category->getType()->getSlugKey();
        $this->slug = $key . $dealType->getSlugKey() . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);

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
    
    public function getHistoriesOrderByDesc(): Collection
    {
        return $this->histories->matching(Criteria::create()->orderBy(['id' => 'DESC']));
    }

    public function isFavorite(): bool
    {
        return $this->isFavorite;
    }

    public function setFavorite(string|User $user): static
    {
        $this->isFavorite = $this->favorites->exists(function ($key, UserFavorite $favorite) use ($user) {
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

    public function incrementView(string|User $user): static
    {
        if (
            $user instanceof User && ($user->getId() === $this->getUser()->getId())
        ) {
            return $this;
        }

        ++$this->views;

        return $this;
    }

    public function getAnnouncementAccesses(): Collection
    {
        return $this->announcementAccesses;
    }

    public function getType(): ?AnnouncementType
    {
        return $this->getCategory()->getType();
    }

    public function getTypeLabel(): ?string
    {
        return $this->getType()->label();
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

    public function getDealType(): DealType
    {
        return $this->dealType;
    }

    public function getDealTypeLabel(): string
    {
        return $this->dealType->label();
    }

    public function setDealType(DealType $dealType): self
    {
        $this->dealType = $dealType;

        return $this;
    }

    public function getModerationHistories(): ?Collection
    {
        return $this->moderationHistories;
    }

    public function getModerator(): ?Staff
    {
        return $this->getModerationHistories()->isEmpty()
            ? null
            : $this->getModerationHistories()->last()?->getModerator();
    }

    public function getModeratorHistoryStartedAt(): ?\DateTimeInterface
    {
        return $this->getModerationHistories()->isEmpty()
            ? null
            : $this->getModerationHistories()->last()?->getStartedAt();
    }

    public function getModeratorHistoryFinishedAt(): ?\DateTimeInterface
    {
        return $this->getModerationHistories()->isEmpty()
            ? null
            : $this->getModerationHistories()->last()?->getFinishedAt();
    }

    public function getModeratorHistoryStatus(): ?string
    {
        return $this->getModerationHistories()->isEmpty()
            ? null
            : $this->getModerationHistories()->last()?->getStatus();
    }

    public function getUserFullName(): string
    {
        return $this->getUser()->getFullName();
    }

    public function getUserId(): ?int
    {
        return $this->getUser()->getId();
    }

    public function getModeratorFullName(): ?string
    {
        return $this->getModerator()?->getFullName();
    }

    public function getModeratorId(): ?int
    {
        return $this->getModerator()?->getId();
    }

    public function getCategoryTitle(): string
    {
        return $this->getCategory()->getTitle()['uz'];
    }

    public function getTransactions(): Collection
    {
        return $this->transactions;
    }

    public function getReservedAmount(): float
    {
        return $this
            ->getTransactions()
            ->filter(function (UserTransaction $transaction): bool {
                return $transaction->getType() === UserTransaction::RESERVED
                    && $transaction->getStatus() === UserTransaction::STATUS_PENDING;
            })
            ->reduce(function (float $carry, UserTransaction $transaction): float {
                return $carry + $transaction->getAmount();
            }, 0.0);
    }

    public function getUsageDays(): int
    {
        return $this->getStoppedAt()?->diff($this->getAcceptedAt())->days ?: 0;
    }

    public function getAllowedDays(): int
    {
        return $this->getExpiredAt()?->diff($this->getAcceptedAt())->days ?: 0;
    }

    public function getReactivationAt(): ?\DateTimeImmutable
    {
        $expiredAt = $this->getExpiredAt();

        if (!$expiredAt) {
            return null;
        }

        $reactivationAt = $expiredAt->add(new \DateInterval('P1D'));
        $now = new \DateTimeImmutable();

        if ($reactivationAt < $now) {
            return $now;
        }

        return $reactivationAt;
    }

    public function isFrozen(): ?bool
    {
        return $this->isFrozen;
    }

    public function setIsFrozen(?bool $isFrozen): self
    {
        $this->isFrozen = $isFrozen;

        return $this;
    }
}
