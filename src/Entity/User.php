<?php

namespace App\Entity;

use App\Entity\UserTariff;
use App\Entity\UserTransaction;
use App\Repository\UserRepository;
use App\Service\PhoneNumberSanitizer;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
class User extends AbstractUser
{
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $pincode = null;

    #[ORM\Column]
    private ?float $balance = 0;

    #[ORM\Column(type: 'boolean', nullable: true, options: ['default' => true])]
    private ?bool $isEnabledPushNotification = true;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $bonus = [];

    #[ORM\OneToMany(targetEntity: RealEstate::class, mappedBy: 'user')]
    private Collection $realEstates;

    #[ORM\OneToMany(targetEntity: UserCar::class, mappedBy: 'user')]
    private Collection $userCars;

    #[ORM\OneToMany(targetEntity: UserFavorite::class, mappedBy: 'user')]
    private Collection $favorites;

    #[ORM\OneToMany(targetEntity: Announcement::class, mappedBy: 'user')]
    private Collection $announcements;

    #[ORM\OneToMany(targetEntity: AnnouncementAccess::class, mappedBy: 'user')]
    private Collection $announcementAccesses;

    #[ORM\OneToMany(targetEntity: ServiceRequest::class, mappedBy: 'user')]
    private Collection $serviceRequests;

    #[ORM\OneToMany(targetEntity: UserTransaction::class, mappedBy: 'user')]
    private Collection $userTransactions;

    #[ORM\OneToMany(targetEntity: UserTariff::class, mappedBy: 'user')]
    private Collection $userTariffs;

    #[ORM\OneToOne(targetEntity: Identification::class, orphanRemoval: true, cascade: ['remove'])]
    private ?Identification $identification = null;

    public function __construct()
    {
        $this->serviceRequests = new ArrayCollection();
        $this->userCars = new ArrayCollection();
        $this->realEstates = new ArrayCollection();
        $this->userTransactions = new ArrayCollection();
        $this->announcements = new ArrayCollection();
        $this->favorites = new ArrayCollection();
        $this->announcementAccesses = new ArrayCollection();
        $this->userTariffs = new ArrayCollection();
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): static
    {
        $this->phone = PhoneNumberSanitizer::sanitize($phone);

        return $this;
    }

    public function getPincode(): ?string
    {
        return $this->pincode;
    }

    public function setPincode(?string $pincode): static
    {
        $this->pincode = $pincode;

        return $this;
    }

    public function getUserIdentifier(): string
    {
        if (!$this->phone) {
            throw new \LogicException('User has no phone set.');
        }

        return $this->phone;
    }

    public function getRealEstates(): Collection
    {
        return $this->realEstates;
    }

    public function getUserCars(): Collection
    {
        return $this->userCars;
    }

    public function getServiceRequests(): Collection
    {
        return $this->serviceRequests;
    }

    public function getFavorites(): Collection
    {
        return $this->favorites;
    }

    public function getAnnouncements(): Collection
    {
        return $this->announcements;
    }

    public function getUserTransactions(): Collection
    {
        return $this->userTransactions;
    }

    public function getAnnouncementAccesses(): Collection
    {
        return $this->announcementAccesses;
    }

    public function getUserTariffs(): Collection
    {
        return $this->userTariffs;
    }

    public function getBalance(): ?float
    {
        return $this->balance;
    }

    public function setBalance(?float $balance): static
    {
        $this->balance = $balance;

        return $this;
    }

    public function getIdentification(): ?Identification
    {
        return $this->identification;
    }

    public function setIdentification(?Identification $identification): static
    {
        $this->identification = $identification;

        return $this;
    }

    public function isIdentified(): bool
    {
        return null !== $this->identification;
    }

    public function isFirstAnnouncement(): bool
    {
        return !empty($this->bonus['post']);
    }

    public function getBonus(): ?array
    {
        return $this->bonus;
    }

    public function setBonus(?array $bonus): static
    {
        $this->bonus = $bonus;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getFullName()
    {
        return "{$this->lastName} {$this->firstName}";
    }

    public function isEnabledPushNotification(): ?bool
    {
        return $this->isEnabledPushNotification;
    }

    public function setIsEnabledPushNotification(?bool $isEnabledPushNotofication): self
    {
        $this->isEnabledPushNotification = $isEnabledPushNotofication;

        return $this;
    }

    public function getUsedBalance(): int
    {
        return abs($this
            ->getUserTransactions()
            ->filter(fn(UserTransaction $transaction) => $transaction->getType() !== UserTransaction::INPUT)
            ->reduce(
                fn(int $carry, UserTransaction $transaction) => $carry + $transaction->getAmount(),
                0
            ) - $this->getBalance()) ?: 0;
    }

    public function getAnnouncementCount(): int
    {
        return $this->getAnnouncements()->count();
    }

    public function getEstateCount(): int
    {
        return $this->getRealEstates()->count() + $this->getUserCars()->count();
    }

    public function getAnnouncementAccessCount(): int
    {
        return $this->getAnnouncementAccesses()->count();
    }

    public function getUserTariffCount(): int
    {
        return $this->getUserTariffs()->count();
    }
}
