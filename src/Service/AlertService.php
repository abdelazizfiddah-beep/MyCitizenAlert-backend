<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\AlertCreateDTO;
use App\Entity\Alert;
use App\Entity\Tenant;
use App\Entity\User;
use App\Repository\CategoryRepository;
use App\Repository\PriorityRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AlertService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CategoryRepository $categoryRepository,
        private readonly PriorityRepository $priorityRepository,
    ) {}

    public function create(AlertCreateDTO $dto, Tenant $tenant, ?User $reporter): Alert
    {
        $category = $this->categoryRepository->find($dto->categoryId);
        if (!$category) {
            throw new \DomainException('Catégorie invalide.');
        }

        $priority = $this->priorityRepository->findOneBy(['level' => $dto->priorityLevel]);
        if (!$priority) {
            throw new \DomainException('Priorité invalide.');
        }

        $alert = new Alert();
        $alert->setTitle($dto->title);
        $alert->setLat($dto->lat);
        $alert->setLng($dto->lng);
        $alert->setDescription($dto->description);
        $alert->setAddress($dto->address);
        $alert->setImages($dto->images);
        $alert->setVocaux($dto->vocaux);
        $alert->setTenant($tenant);
        $alert->setCategory($category);
        $alert->setPriority($priority);
        $alert->setReporter($reporter);
        $alert->setDangerLevel($dto->dangerLevel);

        $this->em->persist($alert);
        $this->em->flush();

        return $alert;
    }
}
