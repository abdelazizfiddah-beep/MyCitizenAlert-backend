<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
#[ORM\Table(name: 'categories')]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string', length: 80)]
    #[Assert\NotBlank]
    private string $label;

    #[ORM\Column(type: 'string', length: 40)]
    private string $icon = 'warning';

    #[ORM\Column(type: 'string', length: 7)]
    private string $color = '#6B7280';

    #[ORM\Column(type: 'string', length: 80, nullable: true)]
    private ?string $institutionType = null;

    #[ORM\Column(type: 'boolean')]
    private bool $forceAnonymous = false;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $slaDays = null;

    public function getId(): int { return $this->id; }
    public function getLabel(): string { return $this->label; }
    public function setLabel(string $label): self { $this->label = $label; return $this; }
    public function getIcon(): string { return $this->icon; }
    public function setIcon(string $icon): self { $this->icon = $icon; return $this; }
    public function getColor(): string { return $this->color; }
    public function setColor(string $color): self { $this->color = $color; return $this; }
    public function getInstitutionType(): ?string { return $this->institutionType; }
    public function setInstitutionType(?string $v): self { $this->institutionType = $v; return $this; }
    public function isForceAnonymous(): bool { return $this->forceAnonymous; }
    public function setForceAnonymous(bool $v): self { $this->forceAnonymous = $v; return $this; }
    public function getSlaDays(): ?int { return $this->slaDays; }
    public function setSlaDays(?int $v): self { $this->slaDays = $v; return $this; }
}
