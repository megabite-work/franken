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
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED = 'failed';
    public const STATUS_PENDING = 'pending';
    public const STATUS_CENCELLED = 'cencelled';
    public const TYPES = [
        self::INPUT,
        self::OUTPUT,
        self::RESERVED,
    ];
    public const STATUSES = [
        self::STATUS_SUCCESS,
        self::STATUS_FAILED,
        self::STATUS_PENDING,
        self::STATUS_CENCELLED,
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
    private ?string $status = null;

    #[ORM\ManyToOne(targetEntity: Tariff::class, inversedBy: 'transactions')]
    private ?Tariff $tariff = null;

    #[ORM\ManyToOne(targetEntity: Announcement::class, inversedBy: 'transactions')]
    private ?Announcement $announcement = null;

    #[ORM\OneToMany(targetEntity: ClickTransaction::class, mappedBy: 'this')]
    private Collection $clickTransactions;

    #[ORM\OneToMany(targetEntity: PaymeTransaction::class, mappedBy: 'this')]
    private Collection $paymeTransactions;

    public function __construct()
    {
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
            default => null,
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

    public function getWhy(): ?array
    {
        return match (true) {
            self::INPUT === $this->type => ['uz' => "Balans to'ldirish", 'ru' => 'Пополнение баланса', 'uzc' => 'Баланс тўлдириш'],
            self::OUTPUT === $this->type && null === $this->announcement => ['uz' => "Paket sotib olish", 'ru' => "Покупка пакета", 'uzc' => "Пакет сотиб олиш"],
            null !== $this->announcement && $this->tariff?->getType() === Tariff::TYPE_VIEW => [
                'uz' => "E'lon ko'rish",
                'ru' => "Просмотр объявления",
                'uzc' => "Элон кўриш",
            ],
            null !== $this->announcement && $this->tariff?->getType() === Tariff::TYPE_POST => [
                'uz' => "E'lon joylashtirish",
                'ru' => "Публикация объявления",
                'uzc' => "Элон жойлаштириш",
            ],
            default => null,
        };
    }

    public function getWhyIdentifier(): ?string
    {
        return match (true) {
            null !== $this->tariff && null === $this->announcement => $this->getTariff()->getTitle()['uz'] ?? null,
            null !== $this->announcement && null !== $this->tariff => $this->getAnnouncement()->getSlug(),
            default => null,
        };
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
            default => null,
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

    public function getTariff(): ?Tariff
    {
        return $this->tariff;
    }

    public function setTariff(?Tariff $tariff): self
    {
        $this->tariff = $tariff;

        return $this;
    }

    public function getAnnouncement(): ?Announcement
    {
        return $this->announcement;
    }

    public function setAnnouncement(?Announcement $announcement): self
    {
        $this->announcement = $announcement;

        return $this;
    }

    public function updateStatusAndUserBalance(string $status)
    {
        $this->setStatus($status);
        $user = $this->getUser();

        if (UserTransaction::INPUT === $this->getType() && UserTransaction::STATUS_SUCCESS === $status) {
            $user->setBalance($user->getBalance() + $this->getAmount());
        } elseif (UserTransaction::OUTPUT === $this->getType() && UserTransaction::STATUS_SUCCESS === $status) {
            $user->setBalance($user->getBalance() - $this->getAmount());
        } elseif (UserTransaction::RESERVED === $this->getType()) {
            if (UserTransaction::STATUS_SUCCESS === $status) {
                $this->setType(UserTransaction::OUTPUT);
            } elseif (UserTransaction::STATUS_CENCELLED === $status) {
                $user->setBalance($user->getBalance() + $this->getAmount());
            }
        }
    }

    public static function createInput(User $user, float $amount): self
    {
        return (new self())
            ->setUser($user)
            ->setType(self::INPUT)
            ->setAmount($amount)
            ->setStatus(self::STATUS_PENDING);
    }

    public static function createOutput(User $user, Tariff $tariff, ?Announcement $announcement = null): self
    {
        $user->setBalance($user->getBalance() - $tariff->getTotalPrice());

        return (new self())
            ->setUser($user)
            ->setType(self::OUTPUT)
            ->setAmount($tariff->getTotalPrice())
            ->setTariff($tariff)
            ->setAnnouncement($announcement)
            ->setStatus(self::STATUS_SUCCESS);
    }

    public static function createReserved(User $user, Tariff $tariff, Announcement $announcement): self
    {
        $user->setBalance($user->getBalance() - $tariff->getTotalPrice());

        return (new self())
            ->setUser($user)
            ->setType(self::RESERVED)
            ->setAmount($tariff->getTotalPrice())
            ->setTariff($tariff)
            ->setAnnouncement($announcement)
            ->setStatus(self::STATUS_PENDING);
    }
}
