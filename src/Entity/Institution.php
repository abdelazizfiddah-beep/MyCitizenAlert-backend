<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\InstitutionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InstitutionRepository::class)]
#[ORM\Table(name: 'institutions')]
class Institution
{
    public const TYPES = [
        'Mairie', 'Police', 'Gendarmerie', 'Pompiers', 'SAMU',
        'EDF', 'ENEDIS', 'DDT', 'SPANC', 'ASL',
        'SDIS', 'ARS', 'ADEME', 'CAF', 'CPAM',
        'Préfecture', 'Sous-Préfecture', 'Conseil Régional',
        'Conseil Départemental', 'Métropole',
        'Communauté de Communes', 'EPCI', 'CCAS',
        'Office de Tourisme', 'ANAH', 'DREAL',
        'ONF', 'Agence de l\'Eau', 'SNCF', 'La Poste',
        'Croix-Rouge', 'Protection Civile', 'Secours Populaire',
        'Secours Catholique', 'Banque Alimentaire', 'MSA',
        'Chambre de Commerce',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string', length: 150)]
    #[Assert\NotBlank]
    private string $name;

    #[ORM\Column(type: 'string', length: 80)]
    #[Assert\Choice(choices: Institution::TYPES)]
    private string $type;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(type: 'string', length: 180, nullable: true)]
    #[Assert\Email]
    private ?string $email = null;

    #[ORM\ManyToOne(targetEntity: Tenant::class, inversedBy: 'institutions')]
    #[ORM\JoinColumn(nullable: false)]
    private Tenant $tenant;

    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'institution')]
    private Collection $agents;

    #[ORM\ManyToMany(targetEntity: Category::class)]
    private Collection $categories;

    public function __construct()
    {
        $this->agents = new ArrayCollection();
        $this->categories = new ArrayCollection();
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }
    public function getType(): string { return $this->type; }
    public function setType(string $type): self { $this->type = $type; return $this; }
    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(?string $phone): self { $this->phone = $phone; return $this; }
    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): self { $this->email = $email; return $this; }
    public function getTenant(): Tenant { return $this->tenant; }
    public function setTenant(Tenant $tenant): self { $this->tenant = $tenant; return $this; }
    public function getAgents(): Collection { return $this->agents; }
    public function getCategories(): Collection { return $this->categories; }
}
