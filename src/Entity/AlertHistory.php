<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\AlertHistoryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AlertHistoryRepository::class)]
#[ORM\Table(name: 'alert_history')]
class AlertHistory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Alert::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Alert $alert;

    #[ORM\Column(length: 50)]
    private string $ancienStatut;

    #[ORM\Column(length: 50)]
    private string $nouveauStatut;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $commentaire = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $auteur = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getAlert(): Alert { return $this->alert; }
    public function setAlert(Alert $alert): self { $this->alert = $alert; return $this; }
    public function getAncienStatut(): string { return $this->ancienStatut; }
    public function setAncienStatut(string $s): self { $this->ancienStatut = $s; return $this; }
    public function getNouveauStatut(): string { return $this->nouveauStatut; }
    public function setNouveauStatut(string $s): self { $this->nouveauStatut = $s; return $this; }
    public function getCommentaire(): ?string { return $this->commentaire; }
    public function setCommentaire(?string $c): self { $this->commentaire = $c; return $this; }
    public function getAuteur(): ?User { return $this->auteur; }
    public function setAuteur(?User $u): self { $this->auteur = $u; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}
