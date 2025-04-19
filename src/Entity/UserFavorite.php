<?php

namespace App\Entity;

use App\Repository\UserFavoriteRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: UserFavoriteRepository::class)]
class UserFavorite
{
    use TimestampableEntity;

    public const TYPE_USER_CAR = 'usercar';
    public const TYPE_REAL_ESTATE = 'realestate';
    public const TYPES = [
        self::TYPE_USER_CAR,
        self::TYPE_REAL_ESTATE,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $filter = null;

    #[ORM\Column(nullable: true)]
    private ?int $announcement_id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $type = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $title = null;

    #[ORM\Column]
    private ?bool $isActive = true;

    #[ORM\Column]
    private ?bool $autoNotify = true;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'favorites')]
    private ?User $user;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFilter(): ?array
    {
        return $this->filter;
    }

    public function setFilter(?array $filter): self
    {
        $this->filter = $filter;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getIsActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(?bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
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

    public function getAnnouncementId(): ?int
    {
        return $this->announcement_id;
    }

    public function setAnnouncementId(?int $announcement_id): self
    {
        $this->announcement_id = $announcement_id;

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

    public function getAutoNotify(): ?bool
    {
        return $this->autoNotify;
    }

    public function setAutoNotify(?bool $autoNotify): self
    {
        $this->autoNotify = $autoNotify;

        return $this;
    }
}
