<?php

namespace App\Entity;

use App\Repository\PhoneVerifyTokenRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PhoneVerifyTokenRepository::class)]
class PhoneVerifyToken
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $phone = null;

    #[ORM\Column]
    private ?int $code = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTime $expiresAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getCode(): ?int
    {
        return $this->code;
    }

    public function setCode(?int $code): self
    {
        $this->code = $code;

        return $this;
    }

    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt;
    }

    public function setExpiresAt(?\DateTime $expiresAt): self
    {
        $this->expiresAt = $expiresAt;

        return $this;
    }

    public function isTokenExpired(): bool
    {
        if ($this->expiresAt === null) {
            return true;
        }

        $expiresAt = (clone $this->getExpiresAt())->modify('+2 minutes');
        
        return new \DateTime() > $expiresAt;
    }
}
