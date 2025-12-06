<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampableTrait;
use App\Repository\DeviceTokenRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DeviceTokenRepository::class)]
#[ORM\Table(name: '`device_token`')]
class DeviceToken
{
    use TimestampableTrait;

    public const PLATFORM_IOS = 'ios';
    public const PLATFORM_ANDROID = 'android';
    public const LANGUAGE_UZ = 'uz';
    public const LANGUAGE_RU = 'ru';
    public const LANGUAGE_UZC = 'uzc';
    public const LANGUAGES = [
        self::LANGUAGE_UZ,
        self::LANGUAGE_RU,
        self::LANGUAGE_UZC,
    ];
    public const PLATFORMS = [
        self::PLATFORM_IOS,
        self::PLATFORM_ANDROID,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $userId = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $token = null;

    #[ORM\Column(length: 10)]
    private ?string $language = null;

    #[ORM\Column(length: 10)]
    private ?string $platform = null;

    #[ORM\Column(type: Types::JSONB)]
    private array $data = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): self
    {
        $this->token = $token;

        return $this;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): self
    {
        $this->language = $language;

        return $this;
    }

    public function getPlatform(): ?string
    {
        return $this->platform;
    }

    public function setPlatform(?string $platform): self
    {
        $this->platform = $platform;

        return $this;
    }

    public function getPost(): ?int
    {
        return $this->data['post'] ?? null;
    }

    public function setPost(?int $post): self
    {
        $this->data['post'] = $post;

        return $this;
    }

    public function getView(): ?int
    {
        return $this->data['view'] ?? null;
    }

    public function setView(?int $view): self
    {
        $this->data['view'] = $view;

        return $this;
    }
}
