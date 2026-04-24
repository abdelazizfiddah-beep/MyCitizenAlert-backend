<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\AlertCommentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AlertCommentRepository::class)]
#[ORM\Table(name: 'alert_comments')]
class AlertComment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: Alert::class, inversedBy: 'comments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Alert $alert;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $author = null;

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank]
    #[Assert\Length(max: 2000)]
    private string $content;

    #[ORM\Column(type: 'boolean')]
    private bool $internal = false;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): int { return $this->id; }
    public function getAlert(): Alert { return $this->alert; }
    public function setAlert(Alert $alert): self { $this->alert = $alert; return $this; }
    public function getAuthor(): ?User { return $this->author; }
    public function setAuthor(?User $author): self { $this->author = $author; return $this; }
    public function getContent(): string { return $this->content; }
    public function setContent(string $content): self { $this->content = $content; return $this; }
    public function isInternal(): bool { return $this->internal; }
    public function setInternal(bool $internal): self { $this->internal = $internal; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}
