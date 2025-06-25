<?php

namespace App\Entity;

use App\Enum\UserLanguage;
use App\Enum\UserRole;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\MappedSuperclass]
#[Gedmo\SoftDeleteable]
abstract class AbstractUser implements UserInterface, PasswordAuthenticatedUserInterface
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255)]
    protected ?string $password = null;

    #[ORM\Column(enumType: UserLanguage::class, nullable: true)]
    protected ?UserLanguage $lang = null;

    #[ORM\Column(enumType: UserRole::class)]
    protected ?UserRole $role = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getRoles(): array
    {
        $roles[] = $this->role->value;

        return \array_unique($roles);
    }

    abstract public function getUserIdentifier(): string;

    public function eraseCredentials(): void
    {
    }

    public function getLang(): ?UserLanguage
    {
        return $this->lang;
    }

    public function setLang(?UserLanguage $lang): static
    {
        $this->lang = $lang;

        return $this;
    }

    public function getRole(): ?UserRole
    {
        return $this->role;
    }

    public function setRole(?UserRole $role): static
    {
        $this->role = $role;

        return $this;
    }
}
