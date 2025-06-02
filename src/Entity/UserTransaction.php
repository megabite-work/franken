<?php

namespace App\Entity;

use App\Repository\UserTransactionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: UserTransactionRepository::class)]
class UserTransaction
{
    use TimestampableEntity;

    public const INPUT = 'input';
    public const OUTPUT = 'output';
    public const RESERVED = 'reserved';
    public const WITH_CARD = 'card';
    public const FOR_TARIFF = 'tariff';
    public const FOR_REAL_ESTATE_ANNOUNCEMENT = 'realestate';
    public const FOR_TOP = 'top';
    public const FOR_USER_CAR_ANNOUNCEMENT = 'usercar';
    public const FOR_SERVICE = 'service';
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED = 'failed';
    public const STATUS_PENDING = 'pending';
    public const STATUS_CENCELLED = 'cenceled';
    public const FORS = [
        self::FOR_TARIFF,
        self::FOR_REAL_ESTATE_ANNOUNCEMENT,
        self::FOR_USER_CAR_ANNOUNCEMENT,
        self::FOR_SERVICE,
        self::WITH_CARD
    ];
    public const TYPES = [
        self::INPUT,
        self::OUTPUT,
        self::RESERVED
    ];
    public const STATUSES = [
        self::STATUS_SUCCESS,
        self::STATUS_FAILED,
        self::STATUS_PENDING,
        self::STATUS_CENCELLED
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'userTransactions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    #[ORM\Column]
    private ?float $amount = null;

    #[ORM\Column(length: 255)]
    private ?string $why = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $source = null;

    #[ORM\Column(length: 255)]
    private ?string $status = null;

    #[ORM\OneToMany(targetEntity: ClickTransaction::class, mappedBy: "userTransaction")]
    private Collection $clickTransactions;

    #[ORM\OneToMany(targetEntity: PaymeTransaction::class, mappedBy: "userTransaction")]
    private Collection $paymeTransactions;

    public function __construct(User $user, string $type, float $amount, string $why, ?string $source = null, ?string $status = null)
    {
        $this->user = $user;
        $this->type = $type;
        $this->amount = $amount;
        $this->why = $why;
        $this->source = $source;
        $this->status = $status ?? self::STATUS_PENDING;
        $this->clickTransactions = new ArrayCollection();
        $this->paymeTransactions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getTypeName(): ?array
    {
        return match ($this->type) {
            self::INPUT => ['uz' => 'Kirim', 'ru' => 'Пополнение', 'uzc' => 'Кирим'],
            self::OUTPUT => ['uz' => 'Chiqim', 'ru' => 'Вывод', 'uzc' => 'Чиқим'],
            self::RESERVED => ['uz' => 'Zahiraga olingan', 'ru' => 'Зарезервировано', 'uzc' => 'Захирага олинган'],
        };
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(float $amount): static
    {
        $this->amount = $amount;

        return $this;
    }

    public function getWhy(): ?string
    {
        return $this->why;
    }

    public function getWhyName(): ?array
    {
        return match ($this->why) {
            self::WITH_CARD => ['uz' => 'Karta orqali', 'ru' => 'По карте', 'uzc' => 'By card'],
            self::FOR_TARIFF => ['uz' => 'Tarif', 'ru' => 'Тариф', 'uzc' => 'Tariff'],
            self::FOR_USER_CAR_ANNOUNCEMENT, self::FOR_REAL_ESTATE_ANNOUNCEMENT => ['uz' => 'E\'lon', 'ru' => 'Объявление', 'uzc' => 'Announcement'],
            self::FOR_SERVICE => ['uz' => 'Xizmat', 'ru' => 'Услуга', 'uzc' => 'Service'],
        };
    }

    public function setWhy(string $why): static
    {
        $this->why = $why;

        return $this;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function getSourceUrl(): ?string
    {
        return match ($this->why) {
            self::FOR_TARIFF => "/api/v1/tariffs/{$this->source}",
            self::FOR_USER_CAR_ANNOUNCEMENT => "/api/v1/user-car-announcements/{$this->source}",
            self::FOR_REAL_ESTATE_ANNOUNCEMENT => "/api/v1/real-estate-announcements/{$this->source}",
            self::FOR_SERVICE => "/api/v1/services/{$this->source}",
            default => '#',
        };
    }

    public function setSource(?string $source): static
    {
        $this->source = $source;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getStatusName(): ?array
    {
        return match ($this->status) {
            self::STATUS_SUCCESS => ['uz' => 'Muvaffaqiyatli', 'ru' => 'Успешно', 'uzc' => 'Successful'],
            self::STATUS_FAILED => ['uz' => 'Muvaffaqiyatsiz', 'ru' => 'Неуспешно', 'uzc' => 'Unsuccessful'],
            self::STATUS_PENDING => ['uz' => 'Kutilmoqda', 'ru' => 'В обработке', 'uzc' => 'Pending'],
            self::STATUS_CENCELLED => ['uz' => 'Bekor qilindi', 'ru' => 'Отменено', 'uzc' => 'Cancelled'],
        };
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getClickTransactions(): Collection
    {
        return $this->clickTransactions;
    }

    public function getPaymeTransactions(): Collection
    {
        return $this->paymeTransactions;
    }
}
