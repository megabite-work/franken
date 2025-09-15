<?php

namespace App\Entity;

use App\Entity\Category;
use App\Repository\RealEstateRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: RealEstateRepository::class)]
class RealEstate
{
    use TimestampableEntity;

    public const FETCH_SERVICE_KEY = 'RE_A/U';
    public const DEFAULT_ACTIVE_DATE = 10;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $cadastreCode = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true])]
    private ?array $address = null;

    #[ORM\Column(nullable: true)]
    private ?int $invCost = null;

    #[ORM\Column(nullable: true)]
    private ?float $totalArea = null;

    #[ORM\Column(nullable: true)]
    private ?float $landArea = null;

    #[ORM\Column(nullable: true)]
    private ?float $extraLandArea = null;

    #[ORM\Column(nullable: true)]
    private ?float $percentage = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'realEstates')]
    private ?User $user = null;

    #[ORM\Column(nullable: false)]
    protected ?int $categoryId = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isActive(): bool
    {
        return (new \DateTimeImmutable())->diff($this->getUpdatedAt())->days <= self::DEFAULT_ACTIVE_DATE;
    }

    public function getCadastreCode(): ?string
    {
        return $this->cadastreCode;
    }

    public function setCadastreCode(?string $cadastreCode): self
    {
        $this->cadastreCode = $cadastreCode;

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

    public function getAddress(): ?array
    {
        return $this->address;
    }

    public function setAddress(?array $address): self
    {
        $this->address = $address;

        return $this;
    }

    public function getInvCost(): ?int
    {
        return $this->invCost;
    }

    public function setInvCost(?int $invCost): self
    {
        $this->invCost = $invCost;

        return $this;
    }

    public function getTotalArea(): ?float
    {
        return $this->totalArea;
    }

    public function setTotalArea(?float $totalArea): self
    {
        $this->totalArea = $totalArea;

        return $this;
    }

    public function getLandArea(): ?float
    {
        return $this->landArea;
    }

    public function setLandArea(?float $landArea): self
    {
        $this->landArea = $landArea;

        return $this;
    }

    public function getPercentage(): ?float
    {
        return $this->percentage;
    }

    public function setPercentage(?float $percentage): self
    {
        $this->percentage = $percentage;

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

    public function getExtraLandArea(): ?float
    {
        return $this->extraLandArea;
    }

    public function setExtraLandArea(?float $extraLandArea): self
    {
        $this->extraLandArea = $extraLandArea;

        return $this;
    }

    public function getCategoryId(): ?int
    {
        return $this->categoryId;
    }

    public function setCategoryId(?int $categoryId): self
    {
        $this->categoryId = $categoryId;

        return $this;
    }

    public function getleftHour(): int
    {
        $diff = (new \DateTimeImmutable())->diff($this->getUpdatedAt());
        $hoursPassed = ($diff->days * 24) + $diff->h;

        return max(0, (self::DEFAULT_ACTIVE_DATE * 24) - $hoursPassed);
    }
}
