<?php

namespace App\Entity;

use App\Repository\ModerationHistoryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModerationHistoryRepository::class)]
class ModerationHistory
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Announcement::class, inversedBy: 'moderationHistories')]
    private ?Announcement $announcement = null;

    #[ORM\ManyToOne(targetEntity: Staff::class, inversedBy: 'moderationHistories')]
    private ?Staff $moderator = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $finishedAt = null;

    #[ORM\Column]
    private ?string $status = null;

    // #[ORM\Column]
    private ?string $announcementStatus = null;

    public function __construct(Announcement $announcement, Staff $moderator)
    {
        $this->startedAt = new \DateTimeImmutable();
        $this->announcement = $announcement;
        $this->moderator = $moderator;
        $this->status = self::STATUS_PENDING;
        $this->announcementStatus = $announcement->getStatusName();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAnnouncement(): ?Announcement
    {
        return $this->announcement;
    }

    public function setAnnouncement(?Announcement $announcement): static
    {
        $this->announcement = $announcement;

        return $this;
    }

    public function getStartedAt(): ?\DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function setStartedAt(?\DateTimeImmutable $startedAt): static
    {
        $this->startedAt = $startedAt;

        return $this;
    }

    public function getFinishedAt(): ?\DateTimeImmutable
    {
        return $this->finishedAt;
    }

    public function setFinishedAt(?\DateTimeImmutable $finishedAt): static
    {
        $this->finishedAt = $finishedAt;

        return $this;
    }

    public function getModerator(): ?Staff
    {
        return $this->moderator;
    }

    public function setModerator(?Staff $moderator): static
    {
        $this->moderator = $moderator;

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
        if (!$this->finishedAt) {
            return 0;
        }

        return $this->finishedAt->getTimestamp() - $this->startedAt->getTimestamp();
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }
}
