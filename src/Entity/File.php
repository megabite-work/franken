<?php

namespace App\Entity;

use App\Entity\AbstractUser;
use App\Entity\User;
use App\Repository\FileRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: FileRepository::class)]
#[ORM\UniqueConstraint(fields: ['fileKey'])]
#[ORM\Index(fields: ['targetId', 'targetClass'])]
class File
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 512)]
    protected string $originalName;

    #[ORM\Column(type: Types::STRING, length: 512)]
    protected string $fileName;

    #[ORM\Column]
    protected string $fileKey;

    #[ORM\Column(type: Types::STRING, length: 512)]
    protected string $path;

    #[ORM\Column(nullable: true)]
    protected ?int $size = null;

    #[ORM\Column(nullable: true)]
    protected ?string $mimeType = null;

    #[ORM\Column(nullable: true)]
    protected ?string $targetClass = null;

    #[ORM\Column(nullable: true)]
    protected ?int $targetId = null;

    #[ORM\Column(nullable: true)]
    private ?string $title = null;

    #[ORM\Column(nullable: true)]
    private ?string $subtype = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    protected ?User $createdBy = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOriginalName(): string
    {
        return $this->originalName;
    }

    public function setOriginalName(string $originalName): self
    {
        $this->originalName = $originalName;

        return $this;
    }

    public function getFileName(): string
    {
        return $this->fileName;
    }

    public function setFileName(string $fileName): self
    {
        $this->fileName = $fileName;

        return $this;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function setPath(string $path): self
    {
        $this->path = $path;

        return $this;
    }

    public function getSize(): ?int
    {
        return $this->size;
    }

    public function getSizeInMb(): ?string
    {
        return round($this->size / 1024 / 1024, 2).' MB';
    }

    public function setSize(?int $size): self
    {
        $this->size = $size;

        return $this;
    }

    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }

    public function setMimeType(?string $mimeType): self
    {
        $this->mimeType = $mimeType;

        return $this;
    }

    public function getCreatedBy(): ?AbstractUser
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?AbstractUser $createdBy): self
    {
        $this->createdBy = $createdBy instanceof User ? $createdBy : null;

        return $this;
    }

    public function getType(): string
    {
        $ext = pathinfo($this->getPath(), PATHINFO_EXTENSION);

        return match (true) {
            \in_array($ext, ['jpeg', 'jpg', 'png', 'gif', 'webp', 'svg'], true) => 'image',
            \in_array($ext, ['mp4', 'webm', 'ogg'], true) => 'video',
            default => 'file',
        };
    }

    public function getTargetClass(): ?string
    {
        return $this->targetClass;
    }

    public function setTargetClass(?string $targetClass): self
    {
        $this->targetClass = $targetClass;

        return $this;
    }

    public function getTargetId(): ?int
    {
        return $this->targetId;
    }

    public function setTargetId(?int $targetId): self
    {
        $this->targetId = $targetId;

        return $this;
    }

    public function getSubtype(): ?string
    {
        return $this->subtype;
    }

    public function setSubtype(?string $subtype): self
    {
        $this->subtype = $subtype;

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

    public function getFileKey(): string
    {
        return $this->fileKey;
    }

    public function setFileKey(string $fileKey): self
    {
        $this->fileKey = $fileKey;

        return $this;
    }
}
