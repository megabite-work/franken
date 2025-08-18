<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\AnnouncementAccessRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: AnnouncementAccessRepository::class)]
class AnnouncementAccess
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'announcementAccesses')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Announcement::class, inversedBy: 'announcementAccesses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Announcement $announcement = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $startedAt;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $deviceToken = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tariffName = null;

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

    public function getDeviceToken(): ?string
    {
        return $this->deviceToken;
    }

    public function setDeviceToken(?string $deviceToken): self
    {
        $this->deviceToken = $deviceToken;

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

    public static function checkExistsAndCreate(User|string $user, Announcement $announcement, ?string $tariffName): self
    {
        return $announcement->getUserAnnouncementAccess($user)
            ?? (new AnnouncementAccess())
            ->setUser($user instanceof User ? $user : null)
            ->setDeviceToken($user instanceof User ? null : $user)
            ->setAnnouncement($announcement)
            ->setTariffName($tariffName);
    }

    public function getTariffName(): ?string
    {
        return $this->tariffName;
    }

    public function setTariffName(?string $tariffName): self
    {
        $this->tariffName = $tariffName;

        return $this;
    }
}
