<?php

namespace App\Entity;

use App\Entity\AttributeCategoryService;
use App\Entity\CategoryServiceEntity;
use App\Entity\UserCarAnnouncement;
use App\Repository\ServiceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: ServiceRepository::class)]
#[Gedmo\SoftDeleteable]
class Service
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    public const TYPE_MAIN = 'main';
    public const TYPE_MANAGEMENT = 'management';
    public const TYPE_SALE = 'sale';
    public const TYPE_INTERNAL = 'internal';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true])]
    protected ?array $title = null;

    #[ORM\Column(nullable: true)]
    protected ?float $price = null;

    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $priceOption = null;

    #[ORM\Column(nullable: true)]
    protected ?string $image = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    protected ?array $description = null;

    #[ORM\Column(length: 255)]
    protected ?string $type = null;

    #[ORM\Column]
    protected ?bool $isActive = false;

    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $key = null;

    #[ORM\Column(nullable: true, name: '`sort`')]
    protected ?int $sort = null;

    #[ORM\ManyToMany(targetEntity: UserService::class, mappedBy: 'service')]
    private Collection $userServices;

    #[ORM\OneToMany(targetEntity: RealEstateAnnouncement::class, mappedBy: 'service')]
    private Collection $realEstateAnnouncements;

    #[ORM\OneToMany(targetEntity: UserCarAnnouncement::class, mappedBy: 'service')]
    private Collection $userCarAnnouncements;

    #[ORM\OneToMany(targetEntity: AttributeCategoryService::class, mappedBy: "service")]
    private Collection $attributeCategoryServices;

    #[ORM\OneToMany(targetEntity: CategoryServiceEntity::class, mappedBy: "service")]
    private Collection $categoryServiceEntities;

    public function __construct()
    {
        $this->userServices = new ArrayCollection();
        $this->userCarAnnouncements = new ArrayCollection();
        $this->realEstateAnnouncements = new ArrayCollection();
        $this->attributeCategoryServices = new ArrayCollection();
        $this->categoryServiceEntities = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?array
    {
        return $this->title;
    }

    public function setTitle(?array $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function getPriceOption(): ?string
    {
        return $this->priceOption;
    }

    public function setPriceOption(?string $priceOption): self
    {
        $this->priceOption = $priceOption;

        return $this;
    }

    public function setPrice(?float $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): self
    {
        $this->image = $image;

        return $this;
    }

    public function getDescription(): ?array
    {
        return $this->description;
    }

    public function setDescription(?array $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getUsers(): Collection
    {
        return $this->userServices;
    }

    public function getAttributeCategoryServices(): Collection
    {
        return $this->attributeCategoryServices;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getTypeName(): ?string
    {
        return match ($this->type) {
            self::TYPE_MAIN => 'Asosiy xizmatlar',
            self::TYPE_MANAGEMENT => 'Boshqarish va saqlash',
            self::TYPE_SALE => 'Sotuvga tayyorlash',
            self::TYPE_INTERNAL => 'Ichki xizmatlar',
            default => null,
        };
    }

    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getRealEstateAnnouncements(): Collection
    {
        return $this->realEstateAnnouncements;
    }

    public function getUserCarAnnouncements(): Collection
    {
        return $this->userCarAnnouncements;
    }

    public function getKey(): ?string
    {
        return $this->key;
    }

    public function setKey(?string $key): self
    {
        $this->key = $key;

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

    public function getCategoryServiceEntities(): Collection
    {
        return $this->categoryServiceEntities;
    }

    public function getSort(): ?int
    {
        return $this->sort;
    }

    public function setSort(?int $sort): self
    {
        $this->sort = $sort;

        return $this;
    }
}
