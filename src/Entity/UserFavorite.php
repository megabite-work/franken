<?php

namespace App\Entity;

use App\Entity\Announcement;
use App\Repository\UserFavoriteRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: UserFavoriteRepository::class)]
class UserFavorite
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $filter = null;

    #[ORM\ManyToOne(targetEntity: Announcement::class, inversedBy: 'favorites')]
    private ?Announcement $announcement = null;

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

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setActive(?bool $isActive): self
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

    public function getAutoNotify(): ?bool
    {
        return $this->autoNotify;
    }

    public function setAutoNotify(?bool $autoNotify): self
    {
        $this->autoNotify = $autoNotify;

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
}
