<?php

namespace App\Entity;

use App\Repository\IdentificationRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: IdentificationRepository::class)]
class Identification
{
    use TimestampableEntity;

    public const DEFAULT_EXPIRATION_TIME = 1200; // 20 minutes

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 64)]
    private ?string $requestId = null;

    #[ORM\Column(length: 32)]
    private ?string $ip = null;

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $authorizationCode = null;

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $identifierCode = null;

    #[ORM\Column(length: 32, nullable: true)]
    private ?string $identifier = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $signature = null;

    #[ORM\Column(type: 'json_unicode', nullable: true, options: ['jsonb' => true])]
    private array $userData = [];

    #[ORM\Column(nullable: true)]
    private ?int $expiredAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRequestId(): ?string
    {
        return $this->requestId;
    }

    public function setRequestId(?string $requestId): ?self
    {
        $this->requestId = $requestId;

        return $this;
    }

    public function getIp(): ?string
    {
        return $this->ip;
    }

    public function setIp(?string $ip): self
    {
        $this->ip = $ip;

        return $this;
    }

    public function getAuthorizationCode(): ?string
    {
        return $this->authorizationCode;
    }

    public function setAuthorizationCode(?string $authorizationCode): self
    {
        $this->authorizationCode = $authorizationCode;

        return $this;
    }

    public function getIdentifierCode(): ?string
    {
        return $this->identifierCode;
    }

    public function setIdentifierCode(?string $identifierCode): self
    {
        $this->identifierCode = $identifierCode;

        return $this;
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): self
    {
        $this->identifier = $identifier;

        return $this;
    }

    public function getUserData(): array
    {
        return $this->userData;
    }

    public function setUserData(array $userData): self
    {
        $this->userData = $userData;
        $this->identifier = $userData['profile']['pinfl'];
        $this->identifierCode = $userData['profile']['sdkHash'];

        return $this;
    }

    public function getFirstName(): string
    {
        $userData = $this->getUserData();
        if (!$userData) {
            return '';
        }

        return $userData['profile']['firstName'] ?? '';
    }

    public function getLastName(): string
    {
        $userData = $this->getUserData();
        if (!$userData) {
            return '';
        }

        return $userData['profile']['lastName'] ?? '';
    }

    public function getMiddleName(): string
    {
        $userData = $this->getUserData();
        if (!$userData) {
            return '';
        }

        return $userData['profile']['middleName'] ?? '';
    }

    public function getBirthDate(): ?string
    {
        $userData = $this->getUserData();
        if (!$userData) {
            return null;
        }

        $date = $userData['profile']['birthDate'] ?? null;
        if (!$date) {
            return null;
        }

        // 05.10.1998
        $birthDate = \DateTime::createFromFormat('d.m.Y', $date);
        if (!$birthDate) {
            return null;
        }

        return $birthDate->format('d.m.Y');
    }

    public function getGender(): ?string
    {
        $userData = $this->getUserData();
        if (!$userData) {
            return null;
        }

        // 1- Мужчина, 2- Женщина
        return 1 == $userData['profile']['gender'] ? 'male' : 'female';
    }

    public function getPassport(): ?string
    {
        $userData = $this->getUserData();
        if (!$userData) {
            return null;
        }

        return $userData['document']['passData'] ?? null;
    }

    public function getPassportSeries(): ?string
    {
        $passport = $this->getPassport();
        if (!$passport) {
            return null;
        }

        return \substr($passport, 0, 2);
    }

    public function getPassportNumber(): ?string
    {
        $passport = $this->getPassport();
        if (!$passport) {
            return null;
        }

        return \substr($passport, 2);
    }

    public function getPassportIssuedBy(): ?string
    {
        $userData = $this->getUserData();
        if (!$userData) {
            return null;
        }

        return $userData['document']['issuedBy'] ?? null;
    }

    public function getPassportIssuedDate(): ?\DateTimeInterface
    {
        $userData = $this->getUserData();
        if (!$userData) {
            return null;
        }

        $date = $userData['document']['issuedDate'] ?? null;
        if (!$date) {
            return null;
        }

        // 05.10.1998
        $issuedDate = \DateTime::createFromFormat('d.m.Y', $date);
        if (!$issuedDate) {
            return null;
        }

        return $issuedDate;
    }

    public function getPermanentAddress(): ?string
    {
        $userData = $this->getUserData();
        if (!$userData) {
            return null;
        }

        return $userData['address']['permanentAddress'] ?? null;
    }

    public function getExpiredAt(): ?int
    {
        return $this->expiredAt;
    }

    public function setExpiredAt(?int $expiredAt): self
    {
        $this->expiredAt = $expiredAt;

        return $this;
    }

    public function isExpired(): bool
    {
        if (!$this->getExpiredAt()) {
            return true;
        }

        return \time() > $this->getExpiredAt();
    }

    public function getExpireTtl(): int
    {
        $ttl = $this->getExpiredAt() - \time();
        if ($ttl < 0) {
            return 0;
        }

        return $ttl;
    }

    public function getSignature(): ?string
    {
        return $this->signature;
    }

    public function setSignature(?string $signature): self
    {
        $this->signature = $signature;

        return $this;
    }
}
