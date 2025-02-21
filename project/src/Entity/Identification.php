<?php

namespace App\Entity;

use App\Repository\IdentificationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Mime\Part\File;

#[ORM\Entity(repositoryClass: IdentificationRepository::class)]
#[Gedmo\SoftDeleteable]
class Identification
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    public const DEFAULT_EXPIRATION_TIME = 1200; // 20 minutes

    #[ORM\Id, ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    protected ?int $id = null;

    #[ORM\Column(name: 'challenge', type: Types::STRING, length: 64)]
    protected ?string $challenge = null;

    #[ORM\Column(name: 'client_ip', type: Types::STRING, length: 32)]
    protected ?string $ip = null;

    #[ORM\Column(name: 'authorization_code', type: Types::STRING, length: 64, nullable: true)]
    protected ?string $authorizationCode = null;

    #[ORM\OneToOne(targetEntity: File::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'photo_file_id', referencedColumnName: 'id')]
    protected ?File $photo = null;

    #[ORM\Column(name: 'identifier_code', type: Types::STRING, length: 64, nullable: true)]
    protected ?string $identifierCode = null;

    #[ORM\Column(name: 'identifier', type: Types::STRING, length: 32)]
    protected ?string $identifier = null;

    #[ORM\Column(name: 'user_data', type: Types::JSON)]
    protected array $userData = [];

    #[ORM\Column(name: 'created_at', type: Types::INTEGER)]
    protected int $createdAt;

    #[ORM\Column(name: 'expired_at', type: Types::INTEGER, nullable: true)]
    protected ?int $expiredAt = null;

    #[ORM\Column(name: 'updated_at', type: Types::INTEGER, nullable: true)]
    protected ?int $updatedAt = null;

    #[ORM\Column(name: 'identification_document_type', type: Types::STRING, length: 32, nullable: true)]
    protected ?string $identificationDocumentType = null;

    #[ORM\OneToOne(targetEntity: File::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'identification_document_file1_id', referencedColumnName: 'id')]
    protected ?File $identificationDocumentFile1 = null;

    #[ORM\OneToOne(targetEntity: File::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'identification_document_file2_id', referencedColumnName: 'id')]
    protected ?File $identificationDocumentFile2 = null;

    #[ORM\OneToOne(targetEntity: File::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'identification_selfie_file_id', referencedColumnName: 'id')]
    protected ?File $identificationSelfieFile = null;

    #[ORM\OneToOne(targetEntity: File::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'identification_video_file_id', referencedColumnName: 'id')]
    protected ?File $identificationVideoFile = null;

    #[ORM\OneToOne(targetEntity: BankCard::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'bank_card_id', referencedColumnName: 'id', nullable: true)]
    protected ?BankCard $bankCard = null;

    #[ORM\OneToOne(targetEntity: File::class, cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'terms_agreement_file_id', referencedColumnName: 'id')]
    protected ?File $termsAgreementFile = null;

    #[ORM\Column(name: 'primary_phone', type: Types::STRING, length: 16, nullable: true)]
    protected ?string $primaryPhone = null;

    #[ORM\Column(name: 'secondary_phone', type: Types::STRING, length: 16, nullable: true)]
    protected ?string $secondaryPhone = null;

    public function __construct()
    {
        $this->createdAt = \time();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getChallenge(): ?string
    {
        return $this->challenge;
    }

    public function setChallenge(?string $challenge): self
    {
        $this->challenge = $challenge;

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

    public function getPhoto(): ?File
    {
        return $this->photo;
    }

    public function setPhoto(?File $photo): self
    {
        $this->photo = $photo;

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

    public function getBirthDate(): ?\DateTimeInterface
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

        return $birthDate;
    }

    public function getGender(): ?string
    {
        $userData = $this->getUserData();
        if (!$userData) {
            return null;
        }

        // 1- Мужчина, 2- Женщина
        return $userData['profile']['gender'] ?? null;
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

    public function getCreatedAt(): int
    {
        return $this->createdAt;
    }

    public function setCreatedAt(int $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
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

    public function getUpdatedAt(): ?int
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?int $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getIdentificationDocumentType(): ?string
    {
        return $this->identificationDocumentType;
    }

    public function setIdentificationDocumentType(?string $identificationDocumentType): self
    {
        $this->identificationDocumentType = $identificationDocumentType;

        return $this;
    }

    public function getIdentificationDocumentFile1(): ?File
    {
        return $this->identificationDocumentFile1;
    }

    public function setIdentificationDocumentFile1(?File $identificationDocumentFile1): self
    {
        $this->identificationDocumentFile1 = $identificationDocumentFile1;

        return $this;
    }

    public function getIdentificationDocumentFile2(): ?File
    {
        return $this->identificationDocumentFile2;
    }

    public function setIdentificationDocumentFile2(?File $identificationDocumentFile2): self
    {
        $this->identificationDocumentFile2 = $identificationDocumentFile2;

        return $this;
    }

    public function getIdentificationSelfieFile(): ?File
    {
        return $this->identificationSelfieFile;
    }

    public function setIdentificationSelfieFile(?File $identificationSelfieFile): self
    {
        $this->identificationSelfieFile = $identificationSelfieFile;

        return $this;
    }

    public function getIdentificationVideoFile(): ?File
    {
        return $this->identificationVideoFile;
    }

    public function setIdentificationVideoFile(?File $identificationVideoFile): self
    {
        $this->identificationVideoFile = $identificationVideoFile;

        return $this;
    }

    public function getBankCard(): ?BankCard
    {
        return $this->bankCard;
    }

    public function setBankCard(?BankCard $bankCard): self
    {
        $this->bankCard = $bankCard;

        return $this;
    }

    public function getTermsAgreementFile(): ?File
    {
        return $this->termsAgreementFile;
    }

    public function setTermsAgreementFile(?File $termsAgreementFile): self
    {
        $this->termsAgreementFile = $termsAgreementFile;

        return $this;
    }

    public function getPrimaryPhone(): ?string
    {
        return $this->primaryPhone;
    }

    public function setPrimaryPhone(?string $primaryPhone): self
    {
        $this->primaryPhone = $primaryPhone;

        return $this;
    }

    public function getSecondaryPhone(): ?string
    {
        return $this->secondaryPhone;
    }

    public function setSecondaryPhone(?string $secondaryPhone): self
    {
        $this->secondaryPhone = $secondaryPhone;

        return $this;
    }
}
