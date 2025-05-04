<?php

namespace App\Entity;

use App\Entity\UserCarAnnouncement;
use App\Entity\UserService;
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
    public const ROLE_OPERATOR = 'ROLE_OPERATOR';
    public const ROLE_ADMIN = 'ROLE_ADMIN';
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

    #[ORM\Column(length: 255)]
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
    private ?array $bonus = null;

    #[ORM\OneToMany(targetEntity: RealEstate::class, mappedBy: 'user', orphanRemoval: true, cascade: ['remove'])]
    private Collection $realEstates;

    #[ORM\OneToMany(targetEntity: UserCar::class, mappedBy: 'user', orphanRemoval: true, cascade: ['remove'])]
    private Collection $userCars;

    #[ORM\OneToMany(targetEntity: UserFavorite::class, mappedBy: 'user', orphanRemoval: true, cascade: ['remove'])]
    private Collection $favorites;
    
    #[ORM\OneToMany(targetEntity: RealEstateAnnouncement::class, mappedBy: 'user', orphanRemoval: true, cascade: ['remove'])]
    private Collection $realEstateAnnouncements;

    #[ORM\OneToMany(targetEntity: UserCarAnnouncement::class, mappedBy: 'user', orphanRemoval: true, cascade: ['remove'])]
    private Collection $userCarAnnouncements;

    #[ORM\OneToMany(targetEntity: UserService::class, mappedBy: 'user', orphanRemoval: true, cascade: ['remove'])]
    private Collection $userServices;

    #[ORM\OneToMany(targetEntity: UserTransaction::class, mappedBy: 'user', orphanRemoval: true, cascade: ['remove'])]
    private Collection $userTransactions;

    #[ORM\OneToOne(targetEntity: Identification::class, orphanRemoval: true, cascade: ['remove'])]
    private ?Identification $identification = null;

    public function __construct()
    {
        $this->userServices = new ArrayCollection();
        $this->userCars = new ArrayCollection();
        $this->realEstates = new ArrayCollection();
        $this->userTransactions = new ArrayCollection();
        $this->userCarAnnouncements = new ArrayCollection();
        $this->realEstateAnnouncements = new ArrayCollection();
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

    public function getServices(): Collection
    {
        return $this->userServices;
    }

    public function getFavorites(): Collection
    {
        return $this->favorites;
    }

    public function getRealEstateAnnouncements(): Collection
    {
        return $this->realEstateAnnouncements;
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

    public function getUserCarAnnouncements(): Collection
    {
        return $this->userCarAnnouncements;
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
}
