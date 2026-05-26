<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\AlertCreateDTO;
use App\DTO\AlertStatusDTO;
use App\Entity\Alert;
use App\Entity\AlertAudit;
use App\Entity\AlertComment;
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

        // Audit création
        $audit = new AlertAudit();
        $audit->setAlert($alert);
        $audit->setActor($reporter);
        $audit->setAction('created');
        $audit->setPayload([
            'title' => $dto->title,
            'category' => $category->getLabel(),
            'priority' => $priority->getLabel(),
        ]);

        $this->em->persist($alert);
        $this->em->persist($audit);
        $this->em->flush();

        return $alert;
    }

    public function updateStatus(Alert $alert, AlertStatusDTO $dto, User $actor): Alert
    {
        $oldStatus = $alert->getStatus()->value;

        $alert->setStatus($dto->status);

        // Audit changement statut
        $audit = new AlertAudit();
        $audit->setAlert($alert);
        $audit->setActor($actor);
        $audit->setAction('status_changed');
        $audit->setPayload([
            'from' => $oldStatus,
            'to'   => $dto->status->value,
        ]);
        $this->em->persist($audit);

        // Commentaire optionnel
        if ($dto->comment) {
            $comment = new AlertComment();
            $comment->setAlert($alert);
            $comment->setAuthor($actor);
            $comment->setContent($dto->comment);
            $comment->setInternal(true);
            $this->em->persist($comment);
        }

        $this->em->flush();

        return $alert;
    }

    public function addComment(Alert $alert, string $content, ?User $author, bool $internal = false): AlertComment
    {
        $comment = new AlertComment();
        $comment->setAlert($alert);
        $comment->setAuthor($author);
        $comment->setContent($content);
        $comment->setInternal($internal);

        $this->em->persist($comment);
        $this->em->flush();

        return $comment;
    }
}
