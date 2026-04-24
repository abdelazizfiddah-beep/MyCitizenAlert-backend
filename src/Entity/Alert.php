<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\AlertAudit;
use App\Entity\AlertComment;
use App\Entity\Category;
use App\Entity\Priority;
use App\Entity\Tenant;
use App\Entity\User;
use App\Entity\AlertStatus;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Alert
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $title;

    #[ORM\Column(type: 'float', precision: 10, scale: 8)]
    private float $lat;

    #[ORM\Column(type: 'float', precision: 11, scale: 8)]
    private float $lng;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\ManyToOne(targetEntity: Category::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Category $category;

    #[ORM\ManyToOne(targetEntity: Priority::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Priority $priority;

    #[ORM\ManyToOne(targetEntity: Tenant::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Tenant $tenant;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $reporter = null;

    #[ORM\Column(type: 'json')]
    private array $images = [];

    #[ORM\Column(type: 'json')]
    private array $vocaux = [];

    #[ORM\Column(type: 'boolean')]
    private bool $online = true;

    #[ORM\Column(type: 'string', enumType: AlertStatus::class)]
    private AlertStatus $status;

    #[ORM\Column(type: 'boolean')]
    private bool $slaBreached = false;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $slaDueAt = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\OneToMany(mappedBy: 'alert', targetEntity: AlertComment::class, cascade: ['persist', 'remove'])]
    private Collection $comments;

    #[ORM\OneToMany(mappedBy: 'alert', targetEntity: AlertAudit::class, cascade: ['persist', 'remove'])]
    private Collection $audits;

    #[ORM\Column]
    private ?int $dangerLevel = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->images = [];
        $this->vocaux = [];
        $this->comments = new ArrayCollection();
        $this->audits = new ArrayCollection();
        $this->online = true;
        $this->slaBreached = false;
        $this->status = AlertStatus::Pending;
    }

    public function getId(): ?int { return $this->id; }

    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): self { $this->title = $title; return $this; }

    public function getLat(): float { return $this->lat; }
    public function setLat(float $lat): self { $this->lat = $lat; return $this; }

    public function getLng(): float { return $this->lng; }
    public function setLng(float $lng): self { $this->lng = $lng; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }

    public function getAddress(): ?string { return $this->address; }
    public function setAddress(?string $address): self { $this->address = $address; return $this; }

    public function getCategory(): Category { return $this->category; }
    public function setCategory(Category $category): self { $this->category = $category; return $this; }

    public function getPriority(): Priority { return $this->priority; }
    public function setPriority(Priority $priority): self { $this->priority = $priority; return $this; }

    public function getTenant(): Tenant { return $this->tenant; }
    public function setTenant(Tenant $tenant): self { $this->tenant = $tenant; return $this; }

    public function getReporter(): ?User { return $this->reporter; }
    public function setReporter(?User $reporter): self { $this->reporter = $reporter; return $this; }

    public function getImages(): array { return $this->images; }
    public function setImages(array $images): self { $this->images = $images; return $this; }

    public function getVocaux(): array { return $this->vocaux; }
    public function setVocaux(array $vocaux): self { $this->vocaux = $vocaux; return $this; }

    public function isOnline(): bool { return $this->online; }
    public function setOnline(bool $online): self { $this->online = $online; return $this; }

    public function getStatus(): AlertStatus { return $this->status; }
    public function setStatus(AlertStatus $status): self { $this->status = $status; return $this; }

    public function isSlaBreached(): bool { return $this->slaBreached; }
    public function setSlaBreached(bool $slaBreached): self { $this->slaBreached = $slaBreached; return $this; }

    public function getSlaDueAt(): ?\DateTimeImmutable { return $this->slaDueAt; }
    public function setSlaDueAt(?\DateTimeImmutable $slaDueAt): self { $this->slaDueAt = $slaDueAt; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): self { $this->createdAt = $createdAt; return $this; }

    /** @return Collection<int, AlertComment> */
    public function getComments(): Collection { return $this->comments; }

    /** @return Collection<int, AlertAudit> */
    public function getAudits(): Collection { return $this->audits; }

    public function getDangerLevel(): ?int
    {
        return $this->dangerLevel;
    }

    public function setDangerLevel(int $dangerLevel): static
    {
        $this->dangerLevel = $dangerLevel;

        return $this;
    }
}
