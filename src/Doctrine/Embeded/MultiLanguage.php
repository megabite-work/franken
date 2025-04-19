<?php

namespace App\Doctrine\Embeded;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Embeddable]
class MultiLanguage
{
    public const LANGUAGE_UZBEK_LATIN = 'uz';
    public const LANGUAGE_UZBEK_CYRILLIC = 'uzc';
    public const LANGUAGE_RUSSIAN = 'ru';

    public const LANGUAGE_DEFAULT = self::LANGUAGE_UZBEK_LATIN;

    public const ALL_LANGUAGES = [
        self::LANGUAGE_UZBEK_LATIN,
        self::LANGUAGE_UZBEK_CYRILLIC,
        self::LANGUAGE_RUSSIAN,
    ];

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $uz = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $uzc = null;

    #[ORM\Column(name: 'ru', type: Types::STRING, nullable: true)]
    private ?string $ru = null;

    public function __construct(?string $uz = null, ?string $uzc = null, ?string $ru = null)
    {
        $this->uz = $uz;
        $this->uzc = $uzc;
        $this->ru = $ru;
    }

    public function isEmpty(): bool
    {
        return !$this->getRu() && !$this->getUz() && !$this->getUzc();
    }

    public function getUz(): ?string
    {
        return $this->uz;
    }

    public function setUz(?string $uz): self
    {
        $this->uz = $uz;

        return $this;
    }

    public function getUzc(): ?string
    {
        return $this->uzc;
    }

    public function setUzc(?string $uzc): self
    {
        $this->uzc = $uzc;

        return $this;
    }

    public function getRu(): ?string
    {
        return $this->ru;
    }

    public function setRu(?string $ru): self
    {
        $this->ru = $ru;

        return $this;
    }
}
