<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\UserAnnouncementAccessRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: UserAnnouncementAccessRepository::class)]
class UserAnnouncementAccess
{
    use TimestampableEntity;

    public const DEFAULT_EXPIRED_DAY = 15;
    public const TYPE_REAL_ESTATE = "realestate";
    public const TYPE_USER_CAR = "usercar";
    public const TYPES = [self::TYPE_REAL_ESTATE, self::TYPE_USER_CAR];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: "userAnnouncementAccesses")]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?User $user = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    #[ORM\Column]
    private ?int $announcementId = null;

    #[ORM\Column(type: "datetime_immutable")]
    private \DateTimeImmutable $startedAt;

    #[ORM\Column(type: "datetime_immutable")]
    private \DateTimeImmutable $expiresAt;

    public function __construct()
    {
        $this->startedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function getStartedAt(): \DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function setStartedAt(\DateTimeImmutable $startedAt): self
    {
        $this->startedAt = $startedAt;

        return $this;
    }

    public function getExpiresAt(): \DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function setExpiresAt(\DateTimeImmutable $expiresAt): self
    {
        $this->expiresAt = $expiresAt;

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

    public function getAnnouncementId(): ?int
    {
        return $this->announcementId;
    }

    public function setAnnouncementId(?int $announcementId): self
    {
        $this->announcementId = $announcementId;

        return $this;
    }
}
