<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\AlertePopulationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AlertePopulationRepository::class)]
#[ORM\Table(name: 'alertes_population')]
class AlertePopulation
{
    public const TYPES = [
        'urgence'         => '🔴 Urgence absolue',
        'disparition'     => '🟠 Personne disparue',
        'meteo'           => '🟡 Alerte météo',
        'sante'           => '🔵 Alerte sanitaire',
        'securite_civile' => '⚫ Sécurité civile',
        'information'     => '🟢 Information',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private string $type = 'information';

    #[ORM\Column(length: 50)]
    private string $niveau = 'modere';

    #[ORM\Column(length: 255)]
    private string $titre;

    #[ORM\Column(type: 'text')]
    private string $message;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $zone = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $lat = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $lng = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $rayon = null;

    #[ORM\Column(length: 100)]
    private string $emetteur = 'Mairie';

    #[ORM\Column(type: 'boolean')]
    private bool $active = true;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $expiresAt = null;

    #[ORM\ManyToOne(targetEntity: Tenant::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Tenant $tenant;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $photos = [];

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $descriptionPhysique = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $vehicule = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $contactDedie = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $dernierLieuVu = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getType(): string { return $this->type; }
    public function setType(string $type): self { $this->type = $type; return $this; }
    public function getNiveau(): string { return $this->niveau; }
    public function setNiveau(string $niveau): self { $this->niveau = $niveau; return $this; }
    public function getTitre(): string { return $this->titre; }
    public function setTitre(string $titre): self { $this->titre = $titre; return $this; }
    public function getMessage(): string { return $this->message; }
    public function setMessage(string $message): self { $this->message = $message; return $this; }
    public function getZone(): ?string { return $this->zone; }
    public function setZone(?string $zone): self { $this->zone = $zone; return $this; }
    public function getLat(): ?float { return $this->lat; }
    public function setLat(?float $lat): self { $this->lat = $lat; return $this; }
    public function getLng(): ?float { return $this->lng; }
    public function setLng(?float $lng): self { $this->lng = $lng; return $this; }
    public function getRayon(): ?float { return $this->rayon; }
    public function setRayon(?float $rayon): self { $this->rayon = $rayon; return $this; }
    public function getEmetteur(): string { return $this->emetteur; }
    public function setEmetteur(string $emetteur): self { $this->emetteur = $emetteur; return $this; }
    public function isActive(): bool { return $this->active; }
    public function setActive(bool $active): self { $this->active = $active; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getExpiresAt(): ?\DateTimeImmutable { return $this->expiresAt; }
    public function setExpiresAt(?\DateTimeImmutable $expiresAt): self { $this->expiresAt = $expiresAt; return $this; }
    public function getTenant(): Tenant { return $this->tenant; }
    public function setTenant(Tenant $tenant): self { $this->tenant = $tenant; return $this; }
    public function getPhotos(): ?array { return $this->photos; }
    public function setPhotos(?array $photos): self { $this->photos = $photos; return $this; }
    public function getDescriptionPhysique(): ?string { return $this->descriptionPhysique; }
    public function setDescriptionPhysique(?string $v): self { $this->descriptionPhysique = $v; return $this; }
    public function getVehicule(): ?string { return $this->vehicule; }
    public function setVehicule(?string $v): self { $this->vehicule = $v; return $this; }
    public function getContactDedie(): ?string { return $this->contactDedie; }
    public function setContactDedie(?string $v): self { $this->contactDedie = $v; return $this; }
    public function getDernierLieuVu(): ?string { return $this->dernierLieuVu; }
    public function setDernierLieuVu(?string $v): self { $this->dernierLieuVu = $v; return $this; }
}
