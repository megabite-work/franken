<?php

namespace App\Entity;

use App\Repository\ServiceRequestRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: ServiceRequestRepository::class)]
#[Gedmo\SoftDeleteable]
class ServiceRequest
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    #[ORM\OneToMany(targetEntity: ServiceRequestItem::class, mappedBy: 'serviceRequest')]
    private Collection $items;

    #[ORM\Column(type: 'text')]
    private ?string $object = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'serviceRequests')]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Staff::class, inversedBy: 'serviceRequests')]
    private ?Staff $moderator = null;

    public function __construct()
    {
        $this->items = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getItems(): Collection
    {
        return $this->items;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): self
    {
        $this->slug = $slug . '-' . date('y') . substr(preg_replace('/\D/', '', uniqid(more_entropy: true)), -5);

        return $this;
    }

    public function getObject(): ?string
    {
        return $this->object;
    }

    public function setObject(?string $object): self
    {
        $this->object = $object;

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

    public function getModerator(): ?Staff
    {
        return $this->moderator;
    }

    public function setModerator(?Staff $moderator): self
    {
        $this->moderator = $moderator;

        return $this;
    }

    public function getAcceptedItemCount()
    {
        return $this->items->filter(fn (ServiceRequestItem $item) => $item->isAccepted())->count();
    }

    public function getRejectedItemCount()
    {
        return $this->items->filter(fn (ServiceRequestItem $item) => $item->isRejected())->count();
    }

    public function getItemCount()
    {
        return $this->items->count();
    }

    public function getModerationTime()
    {
        if ($this->items->isEmpty()) {
            return 0;
        }

        $d = $this
            ->items
            ->filter(fn (ServiceRequestItem $sri) => $sri->isAccepted() || $sri->isRejected());

        $count = $d->count();
        $avg = round($d->reduce(fn ($acc, ServiceRequestItem $sri) => $acc + $sri->getModerationTime(), 0) / $count);

        return (int) $avg;
    }
}
