<?php

namespace App\Entity;

use App\Repository\ServiceRequestItemRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: ServiceRequestItemRepository::class)]
#[Gedmo\SoftDeleteable]
class ServiceRequestItem
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_PAYED = 'payed';
    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_ACCEPTED,
        self::STATUS_CANCELLED,
        self::STATUS_REJECTED,
        self::STATUS_IN_PROGRESS,
        self::STATUS_COMPLETED,
        self::STATUS_PAYED,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Service::class, inversedBy: 'requestItems')]
    private ?Service $service = null;

    #[ORM\ManyToOne(targetEntity: ServiceRequest::class, inversedBy: 'items')]
    private ?ServiceRequest $serviceRequest = null;

    #[ORM\Column]
    private string $status = self::STATUS_PENDING;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $message = null;

    #[ORM\Column(nullable: true)]
    private ?float $price = null;

    #[ORM\Column(nullable: true)]
    private ?float $commission = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $priceOption = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $acceptedAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $cancelledAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $rejectedAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $endedAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $payedAt = null;

    #[ORM\ManyToOne(targetEntity: Partner::class, inversedBy: 'serviceRequestItems')]
    private ?Partner $partner = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getStatusName(): string
    {
        return match($this->status) {
            self::STATUS_ACCEPTED => 'Qabul qilindi',
            self::STATUS_CANCELLED => 'Bekor qilindi',
            self::STATUS_REJECTED => 'Rad etildi',
            self::STATUS_IN_PROGRESS => 'Jarayonda',
            self::STATUS_COMPLETED => 'Bajarildi',
            self::STATUS_PAYED => "To'landi",
            default => "Kutilmoqda"
            
        };
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

        match ($status) {
            self::STATUS_ACCEPTED => $this->acceptedAt = new \DateTimeImmutable(),
            self::STATUS_CANCELLED => $this->cancelledAt = new \DateTimeImmutable(),
            self::STATUS_REJECTED => $this->rejectedAt = new \DateTimeImmutable(),
            self::STATUS_IN_PROGRESS => $this->startedAt = new \DateTimeImmutable(),
            self::STATUS_COMPLETED => $this->endedAt = new \DateTimeImmutable(),
            self::STATUS_PAYED => $this->payedAt = new \DateTimeImmutable(),
            default => null,
        };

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

    public function getServiceRequest(): ?ServiceRequest
    {
        return $this->serviceRequest;
    }

    public function setServiceRequest(?ServiceRequest $serviceRequest): self
    {
        $this->serviceRequest = $serviceRequest;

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

    public function getCancelledAt(): ?\DateTimeImmutable
    {
        return $this->cancelledAt;
    }

    public function setCancelledAt(?\DateTimeImmutable $cancelledAt): self
    {
        $this->cancelledAt = $cancelledAt;

        return $this;
    }

    public function getStartedAt(): ?\DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function setStartedAt(?\DateTimeImmutable $startedAt): self
    {
        $this->startedAt = $startedAt;

        return $this;
    }

    public function getEndedAt(): ?\DateTimeImmutable
    {
        return $this->endedAt;
    }

    public function setEndedAt(?\DateTimeImmutable $endedAt): self
    {
        $this->endedAt = $endedAt;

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

    public function getPrice(): ?float
    {
        return $this->price ?? $this->getService()?->getPrice();
    }

    public function setPrice(?float $price): self
    {
        $this->price = $price ?? $this->getService()?->getPrice();

        return $this;
    }

    public function getPriceOption(): ?string
    {
        return $this->priceOption ?? $this->getService()?->getPriceOption();
    }

    public function setPriceOption(?string $priceOption): self
    {
        $this->priceOption = $priceOption ?? $this->getService()?->getPriceOption();

        return $this;
    }

    public function getServiceTitle(): ?array
    {
        return $this->getService()?->getTitle();
    }

    public function getPartner(): ?Partner
    {
        return $this->partner;
    }

    public function setPartner(?Partner $partner): self
    {
        $this->partner = $partner;

        return $this;
    }

    public function getRejectedAt(): ?\DateTimeImmutable
    {
        return $this->rejectedAt;
    }

    public function setRejectedAt(?\DateTimeImmutable $rejectedAt): self
    {
        $this->rejectedAt = $rejectedAt;

        return $this;
    }

    public function isAccepted(): bool
    {
        return self::STATUS_ACCEPTED === $this->status;
    }

    public function isRejected(): bool
    {
        return self::STATUS_REJECTED === $this->status;
    }

    public function getModerationTime(): int
    {
        if (!$this->acceptedAt || !$this->rejectedAt) {
            return 0;
        }

        $start = $this->acceptedAt ?? $this->rejectedAt;

        return $start->getTimestamp() - $this->createdAt->getTimestamp();
    }

    public function getCommission(): ?float
    {
        return $this->commission ?? $this->getPartner()?->getCommission();
    }

    public function setCommission(?float $commission): self
    {
        $this->commission = $commission ?? $this->getPartner()?->getCommission();

        return $this;
    }
}
