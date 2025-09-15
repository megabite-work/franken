<?php

namespace App\Entity;

use App\Entity\ModerationHistory;
use App\Enum\ModeratorScope;
use App\Enum\ModeratorType;
use App\Repository\StaffRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StaffRepository::class)]
class Staff extends AbstractUser
{
    #[ORM\Column(length: 255)]
    private ?string $login = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fullName = null;

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $isActive = true;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true], nullable: true)]
    private ?array $types = null;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true], nullable: true)]
    private ?array $scopes = null;

    #[ORM\OneToMany(targetEntity: ModerationHistory::class, mappedBy: 'moderator')]
    private Collection $moderationHistories;

    #[ORM\OneToMany(targetEntity: ServiceRequest::class, mappedBy: 'moderator')]
    private Collection $serviceRequests;

    public function __construct()
    {
        $this->serviceRequests = new ArrayCollection();
        $this->moderationHistories = new ArrayCollection();
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(?string $login): static
    {
        $this->login = $login;

        return $this;
    }

    public function getUserIdentifier(): string
    {
        if (!$this->login) {
            throw new \LogicException('User has no login set.');
        }

        return $this->login;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(?string $fullName): static
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getServiceRequests(): Collection
    {
        return $this->serviceRequests;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setActive(?bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * @return ModeratorScope[]
     */
    public function getScopes(): array
    {
        return array_map(fn($s) => ModeratorScope::tryFrom($s), $this->scopes);
    }

    public function setScopes(array $scopes): static
    {
        $this->scopes = array_map(fn($s) => $s->value, $scopes);

        return $this;
    }

    /**
     * @return ModeratorType[]
     */
    public function getTypes(): array
    {
        return array_map(fn($t) => ModeratorType::tryFrom($t), $this->types);
    }

    public function getModeratorType(): ModeratorType
    {
        return $this->getTypes()[0];
    }

    public function setTypes(array $types): static
    {
        $this->types = array_map(fn($t) => $t->value, $types);

        return $this;
    }

    public function getModerationHistories(): Collection
    {
        return $this->moderationHistories;
    }

    public function getAcceptedAnnouncementCount(): int
    {
        return $this->moderationHistories->filter(fn(ModerationHistory $mh) => $mh->isAccepted())->count();
    }

    public function getRejectedAnnouncementCount(): int
    {
        return $this->moderationHistories->filter(fn(ModerationHistory $mh) => $mh->isRejected())->count();
    }

    public function getAnnouncementCount(): int
    {
        return $this->moderationHistories->count();
    }

    public function getAcceptedRequestCount(): int
    {
        return $this
            ->serviceRequests
            ->filter(
                fn(ServiceRequest $sr) => $sr->getAcceptedItemCount()
            )
            ->count();
    }

    public function getRejectedRequestCount(): int
    {
        return $this
            ->serviceRequests
            ->filter(
                fn(ServiceRequest $sr) => $sr->getRejectedItemCount()
            )
            ->count();
    }

    public function getRequestCount(): int
    {
        return $this->serviceRequests->count();
    }

    public function getAvgAnnouncementModerationTime(): int
    {
        if ($this->moderationHistories->isEmpty()) {
            return 0;
        }

        $d = $this
            ->moderationHistories
            ->filter(fn(ModerationHistory $mh) => $mh->isAccepted() || $mh->isRejected());
        $count = $d->count();
        
        if ($count === 0) {
            return 0;
        }
        
        $avg = round($d->reduce(fn($acc, ModerationHistory $mh) => $acc + $mh->getModerationTime(), 0) / $count);

        return (int) $avg;
    }

    public function getAvgServiceModerationTime(): int
    {
        if ($this->serviceRequests->isEmpty()) {
            return 0;
        }

        $d = $this
            ->serviceRequests
            ->filter(fn(ServiceRequest $sr) => $sr->getAcceptedItemCount() || $sr->getRejectedItemCount());

        $count = $d->count();
        
        if ($count === 0) {
            return 0;
        }
        
        $avg = round($d->reduce(fn($acc, ServiceRequest $sr) => $acc + $sr->getModerationTime(), 0) / $count);

        return (int) $avg;
    }
}
