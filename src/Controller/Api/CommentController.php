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

#[Route('/api/alerts/{id}/comments', name: 'api_comments_')]
final class CommentController extends AbstractController
{
    public function __construct(
        private readonly AlertService $alertService,
    ) {}

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Alert $alert): JsonResponse
    {
        $comments = $alert->getComments()
            ->filter(fn($c) => !$c->isInternal())
            ->toArray();

        return $this->json([
            'data' => array_map(fn($c) => [
                'id'        => $c->getId(),
                'content'   => $c->getContent(),
                'author'    => $c->getAuthor()?->getDisplayName() ?? 'Anonyme',
                'internal'  => $c->isInternal(),
                'createdAt' => $c->getCreatedAt()->format(\DateTimeInterface::ATOM),
            ], array_values($comments))
        ]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Alert $alert, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
        $content = trim($data['content'] ?? '');

        if (empty($content)) {
            return $this->json(['error' => 'Le commentaire ne peut pas être vide.'], Response::HTTP_BAD_REQUEST);
        }

        if (strlen($content) > 2000) {
            return $this->json(['error' => 'Commentaire trop long (max 2000 caractères).'], Response::HTTP_BAD_REQUEST);
        }

        $user = $this->getUser();
        $author = $user instanceof User ? $user : null;

        $comment = $this->alertService->addComment($alert, $content, $author);

        return $this->json([
            'data' => [
                'id'        => $comment->getId(),
                'content'   => $comment->getContent(),
                'author'    => $comment->getAuthor()?->getDisplayName() ?? 'Anonyme',
                'internal'  => $comment->isInternal(),
                'createdAt' => $comment->getCreatedAt()->format(\DateTimeInterface::ATOM),
            ]
        ], Response::HTTP_CREATED);
    }
}
