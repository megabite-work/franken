<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\UserLanguage;
use App\Repository\UserDeviceRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: UserDeviceRepository::class)]
#[Gedmo\SoftDeleteable]
class UserDevice
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    public const DEFAULT_VIEW_COUNT = 3;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\Column(type: 'string', unique: true)]
    private string $deviceToken;

    #[ORM\Column(type: 'string')]
    private string $deviceType;

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $osVersion = null;

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $appVersion = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $lastActiveAt;

    #[ORM\Column(nullable: true)]
    private ?int $bonus = null;

    #[ORM\Column(nullable: true, enumType: UserLanguage::class)]
    private ?UserLanguage $lang = null;

    public function __construct()
    {
        $this->lastActiveAt = new \DateTimeImmutable();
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

    public function getDeviceToken(): string
    {
        return $this->deviceToken;
    }

    public function setDeviceToken(string $deviceToken): self
    {
        $this->deviceToken = $deviceToken;

        return $this;
    }

    public function getDeviceType(): string
    {
        return $this->deviceType;
    }

    public function setDeviceType(string $deviceType): self
    {
        $this->deviceType = $deviceType;

        return $this;
    }

    public function getOsVersion(): ?string
    {
        return $this->osVersion;
    }

    public function setOsVersion(?string $osVersion): self
    {
        $this->osVersion = $osVersion;

        return $this;
    }

    public function getAppVersion(): ?string
    {
        return $this->appVersion;
    }

    public function setAppVersion(?string $appVersion): self
    {
        $this->appVersion = $appVersion;

        return $this;
    }

    public function getLastActiveAt(): \DateTimeImmutable
    {
        return $this->lastActiveAt;
    }

    public function setLastActiveAt(\DateTimeImmutable $lastActiveAt): self
    {
        $this->lastActiveAt = $lastActiveAt;

        return $this;
    }

    public function getBonus(): ?int
    {
        return $this->bonus;
    }

    public function setBonus(?int $bonus): self
    {
        $this->bonus = $bonus;

        return $this;
    }

    public function getLang(): ?UserLanguage
    {
        return $this->lang;
    }

    public function setLang(?UserLanguage $lang): self
    {
        $this->lang = $lang;

        return $this;
    }
}
