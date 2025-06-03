<?php

namespace App\Entity;

use App\Entity\Announcement;
use App\Repository\AnnouncementHistoryRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: AnnouncementHistoryRepository::class)]
class AnnouncementHistory
{
    use TimestampableEntity;

    public const TYPE_PRICE = 'price';
    public const TYPE_POST = 'post';
    public const TYPE_TOP = 'top';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Announcement::class, inversedBy: 'histories')]
    private ?Announcement $announcement = null;

    #[ORM\Column]
    private ?float $price = 0;

    #[ORM\Column]
    private ?float $percentage = 0;

    #[ORM\Column(length: 255, name: '`type`')]
    private ?string $type = self::TYPE_PRICE;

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

    public function getAnnouncement(): ?Announcement
    {
        return $this->announcement;
    }

    public function setAnnouncement(?Announcement $announcement): self
    {
        $this->announcement = $announcement;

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

    public function isReserved(): bool
    {
        return $this->isReserved;
    }

    public function setReserved(bool $isReserved): self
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

    public function getPercentage(): ?float
    {
        return $this->percentage;
    }

    public function setPercentage(?float $percentage): self
    {
        $this->percentage = $percentage;

        return $this;
    }

    public static function createPriceHistory(Announcement $announcement, float $newPrice, float $oldPrice): self
    {
        return (new static())
            ->setAnnouncement($announcement)
            ->setPrice($newPrice)
            ->setPercentage(($oldPrice - $newPrice) / $oldPrice * 100)
            ->setType(self::TYPE_PRICE)
            ->setEndedAt(new \DateTimeImmutable());
    }

    public static function createTopOrPostHistory(
        Announcement $announcement,
        float $price,
        string $type,
        bool $isReserved = false,
        ?\DateTimeImmutable $endedAt = null
    ): self {
        return (new static())
            ->setAnnouncement($announcement)
            ->setPrice($price)
            ->setType($type)
            ->setReserved($isReserved)
            ->setEndedAt($endedAt);
    }
}
