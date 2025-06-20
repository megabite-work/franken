<?php

namespace App\Entity;

use App\Entity\Announcement;
use App\Entity\AttributeCategoryService;
use App\Enum\AnnouncementType;
use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
#[Gedmo\SoftDeleteable]
class Category
{
    use TimestampableEntity;
    use SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'json_unicode', options: ['jsonb' => true])]
    protected ?array $title = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'childrens')]
    private ?self $parent = null;

    #[ORM\Column(enumType: AnnouncementType::class)]
    private AnnouncementType $type;

    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'parent')]
    private Collection $childrens;

    #[ORM\OneToMany(targetEntity: Announcement::class, mappedBy: 'category')]
    private Collection $announcements;

    #[ORM\OneToMany(targetEntity: AttributeCategoryService::class, mappedBy: "category")]
    private Collection $attributeCategoryServices;

    public function __construct()
    {
        $this->childrens = new ArrayCollection();
        $this->announcements = new ArrayCollection();
        $this->attributeCategoryServices = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?array
    {
        return $this->title;
    }

    public function setTitle(array $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getParent(): ?static
    {
        return $this->parent;
    }

    public function setParent(?self $parent): static
    {
        $this->parent = $parent;

        return $this;
    }

    public function getChildrens(): Collection
    {
        return $this->childrens;
    }

    public function getAnnouncements(): Collection
    {
        return $this->announcements;
    }

    public function getAttributeCategoryServices(): Collection
    {
        return $this->attributeCategoryServices;
    }

    public function getType(): AnnouncementType
    {
        return $this->type;
    }

    public function setType(AnnouncementType $type): self
    {
        $this->type = $type;

        return $this;
    }
}
