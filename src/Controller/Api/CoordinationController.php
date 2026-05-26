<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Entity\Alert;
use App\Entity\User;
use App\Service\AlertService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/alerts/{id}/coordination', name: 'api_coordination_')]
final class CoordinationController extends AbstractController
{
    public function __construct(
        private readonly AlertService $alertService,
    ) {}

    #[Route('', name: 'messages', methods: ['GET'])]
    public function messages(Alert $alert): JsonResponse
    {
        // Retourne les commentaires internes (coordination inter-institutions)
        $comments = $alert->getComments()
            ->filter(fn($c) => $c->isInternal())
            ->toArray();

        return $this->json([
            'data' => array_map(fn($c) => [
                'id'           => $c->getId(),
                'content'      => $c->getContent(),
                'author'       => $c->getAuthor()?->getDisplayName() ?? 'Anonyme',
                'institution'  => $c->getAuthor()?->getDisplayName() ?? 'Institution',
                'internal'     => $c->isInternal(),
                'createdAt'    => $c->getCreatedAt()->format(\DateTimeInterface::ATOM),
            ], array_values($comments))
        ]);
    }

    #[Route('', name: 'add_message', methods: ['POST'])]
    public function addMessage(Alert $alert, Request $request): JsonResponse
    {
        $data    = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
        $content = trim($data['content'] ?? '');

        if (empty($content)) {
            return $this->json(['error' => 'Message vide'], Response::HTTP_BAD_REQUEST);
        }

        $user    = $this->getUser();
        $author  = $user instanceof User ? $user : null;

        $comment = $this->alertService->addComment($alert, $content, $author, true);

        return $this->json([
            'data' => [
                'id'          => $comment->getId(),
                'content'     => $comment->getContent(),
                'author'      => $comment->getAuthor()?->getDisplayName() ?? 'Anonyme',
                'institution' => $comment->getAuthor()?->getDisplayName() ?? 'Institution',
                'internal'    => $comment->isInternal(),
                'createdAt'   => $comment->getCreatedAt()->format(\DateTimeInterface::ATOM),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/institutions', name: 'institutions', methods: ['GET'])]
    public function institutionsConcernees(Alert $alert): JsonResponse
    {
        // Retourne les institutions concernées selon la catégorie
        $category = $alert->getCategory();
        $institutionType = $category?->getInstitutionType();

        $institutions = [];

        if ($institutionType) {
            $institutions[] = [
                'type'    => $institutionType,
                'label'   => $institutionType,
                'urgence' => $this->getUrgenceNum($institutionType),
            ];
        }

        // Ajout selon le niveau de danger
        if ($alert->getDangerLevel() >= 4) {
            $institutions[] = ['type' => 'SAMU',     'label' => 'SAMU',     'urgence' => '15'];
            $institutions[] = ['type' => 'Pompiers', 'label' => 'Pompiers', 'urgence' => '18'];
        }

        return $this->json(['data' => array_values(array_unique($institutions, SORT_REGULAR))]);
    }

    private function getUrgenceNum(string $type): string
    {
        return match($type) {
            'Police', 'Gendarmerie' => '17',
            'Pompiers', 'SDIS'      => '18',
            'SAMU'                  => '15',
            default                 => '112'
        };
    }
}
