<?php

namespace App\Entity;

use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use App\Repository\AnnouncementPriceHistoryRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: AnnouncementPriceHistoryRepository::class)]
class AnnouncementPriceHistory
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: RealEstateAnnouncement::class, inversedBy: 'priceHistories')]
    private ?RealEstateAnnouncement $realEstateAnnouncement = null;

    #[ORM\ManyToOne(targetEntity: UserCarAnnouncement::class, inversedBy: 'priceHistories')]
    private ?UserCarAnnouncement $userCarAnnouncement = null;

    #[ORM\Column]
    private ?float $price = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRealEstateAnnouncement(): ?RealEstateAnnouncement
    {
        return $this->realEstateAnnouncement;
    }

    public function setRealEstateAnnouncement(?RealEstateAnnouncement $realEstateAnnouncement): self
    {
        $this->realEstateAnnouncement = $realEstateAnnouncement;

        return $this;
    }

    public function getUserCarAnnouncement(): ?UserCarAnnouncement
    {
        return $this->userCarAnnouncement;
    }

    public function setUserCarAnnouncement(?UserCarAnnouncement $userCarAnnouncement): self
    {
        $this->userCarAnnouncement = $userCarAnnouncement;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): self
    {
        $this->price = $price;

        return $this;
    }
}
