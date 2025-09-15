<?php

namespace App\Entity;

use App\Repository\UserCarRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: UserCarRepository::class)]
class UserCar
{
    use TimestampableEntity;

    public const FETCH_SERVICE_KEY = 'UC_A/U';
    public const DEFAULT_ACTIVE_DATE = 10;
    public const YHXBB_FUEL_TYPES = [
        '1' => 'ГБАСПГ',
        '2' => 'ГБАСНГ',
        '3' => 'Дизель',
        '4' => 'Бензин',
        '5' => 'Электр',
    ];
    public const YHXBB_AUTO_TYPES = [
        '1' => 'Автобус',
        '2' => 'Легковой автомобиль',
        '3' => 'Прицеп',
        '4' => 'Мотоцикл',
        '5' => 'Электротранспорт',
        '6' => 'Грузовой автомобиль',
        '7' => 'Микроавтобус',
        '8' => 'Спецтранспорт',
        '9' => 'Другой',
        '10' => 'Грузопассажирский',
        '11' => 'Полуприцеп',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $model = null;

    #[ORM\Column(length: 255)]
    private ?string $color = null;

    #[ORM\Column]
    private ?int $manufacturingYear = null;

    #[ORM\Column(length: 255)]
    private ?string $autotype = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bodyNumber = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $engineNumber = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $shassiNumber = null;

    #[ORM\Column(length: 255)]
    private ?string $regNumber = null;

    #[ORM\Column(length: 255)]
    private ?string $regDate = null;

    #[ORM\Column(length: 255)]
    private ?string $division = null;

    #[ORM\Column(length: 255)]
    private ?string $owner = null;

    #[ORM\Column(length: 255)]
    private ?string $ownerAddress = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'userCars')]
    private ?User $user = null;

    #[ORM\Column(nullable: false)]
    protected ?int $categoryId = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): self
    {
        $this->model = $model;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): self
    {
        $this->color = $color;

        return $this;
    }

    public function getManufacturingYear(): ?int
    {
        return $this->manufacturingYear;
    }

    public function setManufacturingYear(?int $manufacturingYear): self
    {
        $this->manufacturingYear = $manufacturingYear;

        return $this;
    }

    public function getAutoType(): ?string
    {
        return $this->autotype;
    }

    public function setAutoType(?string $autotype): self
    {
        $this->autotype = $autotype;

        return $this;
    }

    public function getBodyNumber(): ?string
    {
        return $this->bodyNumber;
    }

    public function setBodyNumber(?string $bodyNumber): self
    {
        $this->bodyNumber = $bodyNumber;

        return $this;
    }

    public function getEngineNumber(): ?string
    {
        return $this->engineNumber;
    }

    public function setEngineNumber(?string $engineNumber): self
    {
        $this->engineNumber = $engineNumber;

        return $this;
    }

    public function getShassiNumber(): ?string
    {
        return $this->shassiNumber;
    }

    public function setShassiNumber(?string $shassiNumber): self
    {
        $this->shassiNumber = $shassiNumber;

        return $this;
    }

    public function getRegNumber(): ?string
    {
        return $this->regNumber;
    }

    public function setRegNumber(?string $regNumber): self
    {
        $this->regNumber = $regNumber;

        return $this;
    }

    public function getRegDate(): ?string
    {
        return $this->regDate;
    }

    public function setRegDate(?string $regDate): self
    {
        $this->regDate = $regDate;

        return $this;
    }

    public function getOwner(): ?string
    {
        return $this->owner;
    }

    public function setOwner(?string $owner): self
    {
        $this->owner = $owner;

        return $this;
    }

    public function getOwnerAddress(): ?string
    {
        return $this->ownerAddress;
    }

    public function setOwnerAddress(?string $ownerAddress): self
    {
        $this->ownerAddress = $ownerAddress;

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

    public function getDivision(): ?string
    {
        return $this->division;
    }

    public function setDivision(?string $division): self
    {
        $this->division = $division;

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
