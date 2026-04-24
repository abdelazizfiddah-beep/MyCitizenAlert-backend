<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'users')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    public const ROLE_USER = 'ROLE_USER';
    public const ROLE_INSTITUTION = 'ROLE_INSTITUTION';
    public const ROLE_SUPERADMIN = 'ROLE_SUPERADMIN';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string', length: 180, unique: true)]
    #[Assert\Email]
    #[Assert\NotBlank]
    private string $email;

    #[ORM\Column(type: 'json')]
    private array $roles = [self::ROLE_USER];

    #[ORM\Column(type: 'string')]
    private string $password;

    #[ORM\Column(type: 'string', length: 80)]
    #[Assert\NotBlank]
    private string $displayName;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private ?string $phone = null;

    #[ORM\ManyToOne(targetEntity: Tenant::class, inversedBy: 'users')]
    #[ORM\JoinColumn(nullable: false)]
    private Tenant $tenant;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $onlineAt = null;

    #[ORM\Column(type: 'boolean')]
    private bool $anonymousAlerts = false;

    #[ORM\Column(type: 'boolean')]
    private bool $consentGiven = false;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $consentAt = null;

    #[ORM\OneToMany(targetEntity: Alert::class, mappedBy: 'reporter')]
    private Collection $reportedAlerts;

    #[ORM\ManyToMany(targetEntity: Alert::class, mappedBy: 'assignees')]
    private Collection $assignedAlerts;

    public function __construct()
    {
        $this->reportedAlerts = new ArrayCollection();
        $this->assignedAlerts = new ArrayCollection();
    }

    public function getId(): int { return $this->id; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): self { $this->email = $email; return $this; }
    public function getUserIdentifier(): string { return $this->email; }
    public function getRoles(): array { return array_unique([...$this->roles, self::ROLE_USER]); }
    public function setRoles(array $roles): self { $this->roles = $roles; return $this; }
    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): self { $this->password = $password; return $this; }
    public function eraseCredentials(): void {}
    public function getDisplayName(): string { return $this->displayName; }
    public function setDisplayName(string $displayName): self { $this->displayName = $displayName; return $this; }
    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(?string $phone): self { $this->phone = $phone; return $this; }
    public function getTenant(): Tenant { return $this->tenant; }
    public function setTenant(Tenant $tenant): self { $this->tenant = $tenant; return $this; }
    public function getOnlineAt(): ?\DateTimeImmutable { return $this->onlineAt; }
    public function setOnlineAt(?\DateTimeImmutable $onlineAt): self { $this->onlineAt = $onlineAt; return $this; }
    public function isAnonymousAlerts(): bool { return $this->anonymousAlerts; }
    public function setAnonymousAlerts(bool $v): self { $this->anonymousAlerts = $v; return $this; }
    public function isConsentGiven(): bool { return $this->consentGiven; }
    public function setConsentGiven(bool $v): self { $this->consentGiven = $v; return $this; }
    public function getConsentAt(): ?\DateTimeImmutable { return $this->consentAt; }
    public function setConsentAt(?\DateTimeImmutable $v): self { $this->consentAt = $v; return $this; }
    public function getReportedAlerts(): Collection { return $this->reportedAlerts; }
    public function getAssignedAlerts(): Collection { return $this->assignedAlerts; }
}
