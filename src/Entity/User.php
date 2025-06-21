<?php

namespace App\Entity;

use App\Entity\ServiceRequest;
use App\Entity\ServiceRequestItem;
use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[Gedmo\SoftDeleteable]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    public const ROLE_USER = 'ROLE_USER';
    public const ROLE_MODERATOR = 'ROLE_MODERATOR';
    public const ROLE_ADMIN = 'ROLE_ADMIN';
    public const ROLE_PARTNER = 'ROLE_PARTNER';
    public const LANGUAGE_UZBEK_LATIN = 'uz';
    public const LANGUAGE_UZBEK_CYRILLIC = 'uzc';
    public const LANGUAGE_RUSSIAN = 'ru';
    public const DEFAULT_VIEW_COUNT = 3;
    public const DEFAULT_POST_COUNT = 1;

    public const ALL_LANGUAGES = [
        self::LANGUAGE_UZBEK_LATIN,
        self::LANGUAGE_UZBEK_CYRILLIC,
        self::LANGUAGE_RUSSIAN,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $username = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $pincode = null;

    #[ORM\Column]
    private ?float $balance = 0;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $lang = self::LANGUAGE_UZBEK_LATIN;

    #[ORM\Column(length: 30)]
    private ?string $role = self::ROLE_USER;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private ?array $bonus = [];

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $partnerIsActive = null;

    #[ORM\Column(nullable: true)]
    private ?float $partnerCommission = 0;

    #[ORM\OneToMany(targetEntity: RealEstate::class, mappedBy: 'user')]
    private Collection $realEstates;

    #[ORM\OneToMany(targetEntity: UserCar::class, mappedBy: 'user')]
    private Collection $userCars;

    #[ORM\OneToMany(targetEntity: UserFavorite::class, mappedBy: 'user')]
    private Collection $favorites;

    #[ORM\OneToMany(targetEntity: Announcement::class, mappedBy: 'user')]
    private Collection $announcements;

    #[ORM\OneToMany(targetEntity: Announcement::class, mappedBy: 'moderator')]
    private Collection $checkedAnnouncements;

    #[ORM\OneToMany(targetEntity: ServiceRequest::class, mappedBy: 'user')]
    private Collection $serviceRequests;

    #[ORM\OneToMany(targetEntity: ServiceRequestItem::class, mappedBy: 'partner')]
    private Collection $serviceRequestItems;

    #[ORM\OneToMany(targetEntity: ServiceRequest::class, mappedBy: 'moderator')]
    private Collection $moderatedServiceRequests;

    #[ORM\OneToMany(targetEntity: UserTransaction::class, mappedBy: 'user')]
    private Collection $userTransactions;

    #[ORM\OneToMany(targetEntity: PartnerService::class, mappedBy: 'partner')]
    private Collection $partnerServices;

    #[ORM\OneToOne(targetEntity: Identification::class, orphanRemoval: true, cascade: ['remove'])]
    private ?Identification $identification = null;

    public function __construct()
    {
        $this->serviceRequests = new ArrayCollection();
        $this->moderatedServiceRequests = new ArrayCollection();
        $this->userCars = new ArrayCollection();
        $this->realEstates = new ArrayCollection();
        $this->userTransactions = new ArrayCollection();
        $this->announcements = new ArrayCollection();
        $this->checkedAnnouncements = new ArrayCollection();
        $this->favorites = new ArrayCollection();
        $this->serviceRequestItems = new ArrayCollection();
        $this->partnerServices = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): static
    {
        $this->username = $username;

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

    public function getRoles(): array
    {
        $roles[] = $this->role;

        return \array_unique($roles);
    }

    public function getUserIdentifier(): string
    {
        return $this->phone;
    }

    public function eraseCredentials(): void
    {
        //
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

    public function getBalance(): ?float
    {
        return $this->balance;
    }

    public function setBalance(?float $balance): self
    {
        $this->balance = $balance;

        return $this;
    }

    public function getIdentification(): ?Identification
    {
        return $this->identification;
    }

    public function setIdentification(?Identification $identification): self
    {
        $this->identification = $identification;

        return $this;
    }

    public function isIdentified(): bool
    {
        return $this->identification !== null;
    }

    public function getLang(): ?string
    {
        return $this->lang;
    }

    public function setLang(?string $lang): self
    {
        $this->lang = $lang;

        return $this;
    }

    public function getBonus(): ?array
    {
        return $this->bonus;
    }

    public function setBonus(?array $bonus): self
    {
        $this->bonus = $bonus;

        return $this;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): self
    {
        $this->role = $role;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): self
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): self
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getCheckedAnnouncements(): Collection
    {
        return $this->checkedAnnouncements;
    }

    public function getModeratedServiceRequests(): Collection
    {
        return $this->moderatedServiceRequests;
    }

    public function getServiceRequestItems(): Collection
    {
        return $this->serviceRequestItems;
    }

    public function getPartnerServices(): Collection
    {
        return $this->partnerServices;
    }

    public function isPartnerActive(): ?bool
    {
        return $this->partnerIsActive;
    }

    public function setPartnerIsActive(?bool $partnerIsActive): self
    {
        $this->partnerIsActive = $partnerIsActive;

        return $this;
    }

    public function getPartnerAcceptedServiceRequestItemCount(): ?int
    {
        return $this
            ->getPartnerServices()
            ->filter(
                fn(ServiceRequestItem $item) => $item->getStatus() === ServiceRequestItem::STATUS_ACCEPTED
            )->count();
    }

    public function getPartnerRejectedServiceRequestItemCount(): ?int
    {
        return $this
            ->getPartnerServices()
            ->filter(
                fn(ServiceRequestItem $item) => $item->getStatus() === ServiceRequestItem::STATUS_REJECTED
            )->count();
    }

    public function getPartnerServiceRequestItemCount(): ?int
    {
        return $this
            ->getPartnerServices()
            ->count();
    }

    public function getPartnerSummServiceRequestItem(): ?float
    {
        return $this
            ->getPartnerServices()
            ->filter(
                fn(ServiceRequestItem $item) => $item->getStatus() === ServiceRequestItem::STATUS_PAYED
            )
            ->reduce(fn(float $acc, ServiceRequestItem $item) => $acc + $item->getPrice() ?? 0, 0);
    }

    public function getPartnerCommissionServiceRequestItem(): ?float
    {
        return round($this->getPartnerSummServiceRequestItem() * ($this->partnerCommission / 100), 2);
    }

    public function getPartnerCommission(): ?float
    {
        return $this->partnerCommission;
    }

    public function setPartnerCommission(?float $partnerCommission): self
    {
        $this->partnerCommission = $partnerCommission;

        return $this;
    }
}
