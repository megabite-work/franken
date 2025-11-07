<?php

namespace App\Entity;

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
    public const TYPE_STATUS = 'status';
    public const TYPE_MODERATION = 'moderation';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Announcement::class, inversedBy: 'histories')]
    private ?Announcement $announcement = null;

    #[ORM\Column(length: 255, name: '`type`')]
    private ?string $type = self::TYPE_PRICE;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $data = null;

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
        return $this->getData()['price'] ?? null;
    }

    public function setPrice(?float $price): self
    {
        $this->getData()['price'] = $price;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->getData()['status'] ?? null;
    }

    public function setStatus(?string $status): self
    {
        $this->getData()['status'] = $status;

        return $this;
    }

    public function getStatusName(): ?string
    {
        return $this->getData()['status_name'] ?? null;
    }

    public function setStatusName(?string $statusName): self
    {
        $this->getData()['status_name'] = $statusName;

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

    public function isReserved(): ?bool
    {
        return $this->getData()['is_reserved'] ?? null;
    }

    public function setReserved(bool $isReserved): self
    {
        $this->getData()['is_reserved'] = $isReserved;

        return $this;
    }

    public function isTop(): bool
    {
        return !empty($this->getData()['top']);
    }

    public function isPost(): bool
    {
        return !empty($this->getData()['post']);
    }

    public function getPostPeriod(): ?string
    {
        $format = $this->getPostEndedAt() ? 'd.m.y' : 'd.m.y, H:i';

        return $this->getPostEndedAt() ? $this->getCreatedAt()->format($format) . '-' . $this->getPostEndedAt()?->format($format)
            : $this->getCreatedAt()->format($format);
    }

    public function getTopPeriod(): ?string
    {
        $format = $this->getTopEndedAt() ? 'd.m.y' : 'd.m.y, H:i';

        return $this->getTopEndedAt() ? $this->getCreatedAt()->format($format) . '-' . $this->getTopEndedAt()?->format($format)
            : $this->getCreatedAt()->format($format);
    }

    public function getPostEndedAt(): ?\DateTimeImmutable
    {
        return $this->getData()['post']['ended_at'] ? new \DateTimeImmutable($this->getData()['post']['ended_at']) : null;
    }

    public function getPostPrice(): ?float
    {
        return $this->getData()['post']['price'] ?? null;
    }

    public function getTopPrice(): ?float
    {
        return $this->getData()['top']['price'] ?? null;
    }

    public function getTopEndedAt(): ?\DateTimeImmutable
    {
        return $this->getData()['top']['ended_at'] ? new \DateTimeImmutable($this->getData()['top']['ended_at']) : null;
    }

    public function setPostEndedAt(?\DateTimeImmutable $endedAt): self
    {
        $this->getData()['post']['ended_at'] = $endedAt;

        return $this;
    }

    public function setTopEndedAt(?\DateTimeImmutable $endedAt): self
    {
        $this->getData()['top']['ended_at'] = $endedAt;

        return $this;
    }

    public function getPercentage(): ?float
    {
        return $this->getData()['percentage'] ?? null;
    }

    public function setPercentage(?float $percentage): self
    {
        $this->getData()['percentage'] = $percentage;

        return $this;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function setData(?array $data): self
    {
        $this->data = $data;

        return $this;
    }

    public static function createPriceHistory(Announcement $announcement, float $newPrice, float $oldPrice): self
    {
        return (new self())
            ->setAnnouncement($announcement)
            ->setPrice($newPrice)
            ->setPercentage(round((abs($oldPrice - $newPrice) / $oldPrice) * 100))
            ->setType(self::TYPE_PRICE);
    }
}
