<?php

namespace App\Entity;

use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use App\Repository\AnnouncementPriceHistoryRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: AnnouncementPriceHistoryRepository::class)]
class AnnouncementPriceHistory
{
    use TimestampableEntity;

    public const TYPE_HISTORY = 'history';
    public const TYPE_POST = 'post';
    public const TYPE_TOP = 'top';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: RealEstateAnnouncement::class, inversedBy: 'priceHistories')]
    private ?RealEstateAnnouncement $realEstateAnnouncement = null;

    #[ORM\ManyToOne(targetEntity: UserCarAnnouncement::class, inversedBy: 'priceHistories')]
    private ?UserCarAnnouncement $userCarAnnouncement = null;

    #[ORM\Column]
    private ?float $price = 0;

    #[ORM\Column(length: 255, name: '`type`')]
    private ?string $type = self::TYPE_HISTORY;

    #[ORM\Column]
    private bool $isReserved = false;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    private ?\DateTimeImmutable $endedAt = null;

    public function __construct()
    {
        $this->startedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRealEstateAnnouncement(): ?RealEstateAnnouncement
    {
        return $this->realEstateAnnouncement;
    }

    public function setRealEstateAnnouncement(?RealEstateAnnouncement $realEstateAnnouncement): self
    {
        $this->realEstateAnnouncement = $realEstateAnnouncement;

        return $this;
    }

    public function getUserCarAnnouncement(): ?UserCarAnnouncement
    {
        return $this->userCarAnnouncement;
    }

    public function setUserCarAnnouncement(?UserCarAnnouncement $userCarAnnouncement): self
    {
        $this->userCarAnnouncement = $userCarAnnouncement;

        return $this;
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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function isIsReserved(): bool
    {
        return $this->isReserved;
    }

    public function setIsReserved(bool $isReserved): self
    {
        $this->isReserved = $isReserved;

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
}
