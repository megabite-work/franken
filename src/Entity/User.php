<?php

namespace App\Entity;

use App\Entity\UserCarAnnouncement;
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

    #[ORM\Column(length: 255)]
    private ?string $username = null;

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

    #[ORM\OneToMany(targetEntity: RealEstate::class, mappedBy: 'user')]
    private Collection $realEstates;

    #[ORM\OneToMany(targetEntity: UserCar::class, mappedBy: 'user')]
    private Collection $userCars;

    #[ORM\OneToMany(targetEntity: UserFavorite::class, mappedBy: 'user')]
    private Collection $favorites;
    
    #[ORM\OneToMany(targetEntity: RealEstateAnnouncement::class, mappedBy: 'user')]
    private Collection $realEstateAnnouncements;

    #[ORM\OneToMany(targetEntity: UserCarAnnouncement::class, mappedBy: 'user')]
    private Collection $userCarAnnouncements;

    #[ORM\ManyToMany(targetEntity: Service::class, inversedBy: 'users')]
    #[ORM\JoinTable(name: 'user_service')]
    private Collection $services;

    #[ORM\OneToMany(targetEntity: UserTransaction::class, mappedBy: 'user')]
    private Collection $userTransactions;

    #[ORM\OneToOne(targetEntity: Identification::class)]
    private ?Identification $identification = null;

    public function __construct()
    {
        $this->services = new ArrayCollection();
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
        return $this->services;
    }
    
    public function addService(Service $service): static
    {
        if (! $this->services->contains($service)) {
            $this->services->add($service);
        }

        return $this;
    }

    public function removeService(Service $service): void
    {
        if ($this->services->contains($service)) {
            $this->services->removeElement($service);
        }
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

    public function addUserTransaction(UserTransaction $userTransaction): static
    {
        if (!$this->userTransactions->contains($userTransaction)) {
            $this->userTransactions->add($userTransaction);
            $userTransaction->setUser($this);
        }

        return $this;
    }

    public function removeUserTransaction(UserTransaction $userTransaction): static
    {
        if ($this->userTransactions->removeElement($userTransaction)) {
            if ($userTransaction->getUser() === $this) {
                $userTransaction->setUser(null);
            }
        }

        return $this;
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
}
