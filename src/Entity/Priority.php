<?php

namespace App\Entity;

use App\Repository\PriorityRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity(repositoryClass: PriorityRepository::class)]
#[ORM\Table(name: 'priorities')]
class Priority
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::INTEGER)]
    private ?int $level = null;

    #[ORM\Column(length: 40)]
    private ?string $label = null;

    // getter/setter...
    public function getId(): ?int { return $this->id; }
    public function getLevel(): ?int { return $this->level; }
    public function setLevel(int $level): self { $this->level = $level; return $this; }
    public function getLabel(): ?string { return $this->label; }
    public function setLabel(string $label): self { $this->label = $label; return $this; }
}
