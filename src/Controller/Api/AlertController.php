<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\DTO\AlertCreateDTO;
use App\DTO\AlertStatusDTO;
use App\Entity\Alert;
use App\Entity\AlertStatus;
use App\Entity\User;
use App\Repository\AlertRepository;
use App\Repository\TenantRepository;
use App\Service\AlertService;
use App\Service\MailerService;
use App\Repository\AlertHistoryRepository;
use App\Repository\VoteRepository;
use App\Entity\Vote;
use App\Service\MediaService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/alerts', name: 'api_alerts_')]
final class AlertController extends AbstractController
{
    public function __construct(
        private readonly AlertService $alertService,
        private readonly MailerService $mailerService,
        private readonly AlertRepository $alertRepository,
        private readonly TenantRepository $tenantRepository,
        private readonly MediaService $mediaService,
        private readonly ValidatorInterface $validator,
    ) {}

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $tenant = $this->tenantRepository->findOneBy(['slug' => 'mairie-demo']);

        $page = max(1, (int) $request->query->get('page', 1));
        $limit = min(50, max(10, (int) $request->query->get('limit', 20)));
        $status = $request->query->get('status');
        $categoryId = $request->query->getInt('categoryId') ?: null;

        $alerts = $this->alertRepository->findByTenantPaginated(
            $tenant,
            $page,
            $limit,
            $status ? AlertStatus::from($status) : null,
            $categoryId,
        );

        return $this->json([
            'data' => array_map($this->serializeAlert(...), $alerts['items']),
            'total' => $alerts['total'],
            'page' => $page,
            'pages' => (int) ceil($alerts['total'] / $limit),
        ]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $tenant = $this->tenantRepository->findOneBy(['slug' => 'mairie-demo']);

        $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

        $dto = new AlertCreateDTO(
            title: $data['title'] ?? '',
            lat: (float) ($data['lat'] ?? 0),
            lng: (float) ($data['lng'] ?? 0),
            categoryId: (int) ($data['categoryId'] ?? 0),
            priorityLevel: (int) ($data['priorityLevel'] ?? 1),
            dangerLevel: (int) ($data['dangerLevel'] ?? 3),
            description: $data['description'] ?? null,
            address: $data['address'] ?? null,
            images: $data['images'] ?? [],
            vocaux: $data['vocaux'] ?? [],
        );

        $violations = $this->validator->validate($dto);
        if (count($violations) > 0) {
            return $this->json(['errors' => $this->formatViolations($violations)], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $user = $this->getUser();
        $reporter = $user instanceof User ? $user : null;

        try {
            $alert = $this->alertService->create($dto, $tenant, $reporter);
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_CONFLICT);
        }

        // Envoi email confirmation
        if ($reporter) {
            $this->mailerService->envoyerConfirmationSignalement($alert, $reporter);
        }

        return $this->json(['data' => $this->serializeAlert($alert)], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Alert $alert, Request $request): JsonResponse
    {
        // $this->denyAccessUnlessGranted('ALERT_VIEW', $alert);
        return $this->json(['data' => $this->serializeAlert($alert, true)]);
    }

    #[Route('/{id}/status', name: 'status', methods: ['PATCH'])]
    #[IsGranted('ROLE_INSTITUTION')]
    public function updateStatus(Alert $alert, Request $request): JsonResponse
    {
        // $this->denyAccessUnlessGranted('ALERT_EDIT', $alert);

        $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

        $dto = new AlertStatusDTO(
            status: AlertStatus::from($data['status'] ?? ''),
            comment: $data['comment'] ?? null,
        );

        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Non authentifié.'], Response::HTTP_UNAUTHORIZED);
        }

        $alert = $this->alertService->updateStatus($alert, $dto, $user);

        return $this->json(['data' => $this->serializeAlert($alert)]);
    }

    #[Route('/upload/image', name: 'upload_image', methods: ['POST'])]
    public function uploadImage(Request $request): JsonResponse
    {
        $file = $request->files->get('file');
        if ($file === null) {
            return $this->json(['error' => 'Fichier requis.'], Response::HTTP_BAD_REQUEST);
        }

        $path = $this->mediaService->storeImage($file);

        return $this->json(['path' => $path], Response::HTTP_CREATED);
    }

    #[Route('/upload/vocal', name: 'upload_vocal', methods: ['POST'])]
    public function uploadVocal(Request $request): JsonResponse
    {
        $file = $request->files->get('file');
        if ($file === null) {
            return $this->json(['error' => 'Fichier requis.'], Response::HTTP_BAD_REQUEST);
        }

        $path = $this->mediaService->storeAudio($file);

        return $this->json(['path' => $path], Response::HTTP_CREATED);
    }

    private function serializeAlert(Alert $alert, bool $full = false): array
    {
        $base = [
            'id' => $alert->getId(),
            'title' => $alert->getTitle(),
            'lat' => $alert->getLat(),
            'lng' => $alert->getLng(),
            'address' => $alert->getAddress(),
            'status' => $alert->getStatus()->value,
            'statusLabel' => $alert->getStatus()->label(),
            'statusColor' => $alert->getStatus()->color(),
            'category' => [
                'id' => $alert->getCategory()->getId(),
                'label' => $alert->getCategory()->getLabel(),
                'icon' => $alert->getCategory()->getIcon(),
                'color' => $alert->getCategory()->getColor(),
            ],
            'priority' => [
                'level' => $alert->getPriority()->getLevel(),
                'label' => $alert->getPriority()->getLabel(),
            ],
            'dangerLevel' => $alert->getDangerLevel(),
            'images' => $alert->getImages(),
            'slaBreached' => $alert->isSlaBreached(),
            'slaDueAt' => $alert->getSlaDueAt()?->format(\DateTimeInterface::ATOM),
            'createdAt' => $alert->getCreatedAt()->format(\DateTimeInterface::ATOM),
            'online' => $alert->isOnline(),
        ];

        if ($full) {
            $base['description'] = $alert->getDescription();
            $base['vocaux'] = $alert->getVocaux();
            $base['comments'] = array_map(
                fn($c) => [
                    'id' => $c->getId(),
                    'content' => $c->getContent(),
                    'author' => $c->getAuthor()?->getDisplayName() ?? 'Anonyme',
                    'internal' => $c->isInternal(),
                    'createdAt' => $c->getCreatedAt()->format(\DateTimeInterface::ATOM),
                ],
                $alert->getComments()->toArray()
            );
            $base['audits'] = array_map(
                fn($a) => [
                    'action' => $a->getAction(),
                    'actor' => $a->getActor()?->getDisplayName() ?? 'Système',
                    'payload' => $a->getPayload(),
                    'createdAt' => $a->getCreatedAt()->format(\DateTimeInterface::ATOM),
                ],
                $alert->getAudits()->toArray()
            );
        }

        return $base;
    }

    private function formatViolations(mixed $violations): array
    {
        $errors = [];
        foreach ($violations as $v) {
            $errors[$v->getPropertyPath()] = $v->getMessage();
        }
        return $errors;
    }

    #[Route('/{id}/history', name: 'history', methods: ['GET'])]
    public function history(
        Alert $alert,
        AlertHistoryRepository $historyRepo
    ): JsonResponse {
        $history = $historyRepo->findByAlert($alert);
        return $this->json([
            'data' => array_map(fn($h) => [
                'id'            => $h->getId(),
                'ancienStatut'  => $h->getAncienStatut(),
                'nouveauStatut' => $h->getNouveauStatut(),
                'commentaire'   => $h->getCommentaire(),
                'auteur'        => $h->getAuteur()?->getDisplayName() ?? 'Système',
                'createdAt'     => $h->getCreatedAt()->format(\DateTimeInterface::ATOM),
            ], $history)
        ]);
    }


    #[Route('/{id}/vote', name: 'vote', methods: ['POST'])]
    public function vote(
        Alert $alert,
        VoteRepository $voteRepo,
        EntityManagerInterface $em
    ): JsonResponse {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Non authentifié'], 401);
        }

        $existingVote = $voteRepo->findByAlertAndUser($alert, $user);

        if ($existingVote) {
            $em->remove($existingVote);
            $em->flush();
            return $this->json([
                'voted' => false,
                'total' => $voteRepo->countByAlert($alert)
            ]);
        }

        $vote = new Vote();
        $vote->setAlert($alert);
        $vote->setUser($user);
        $em->persist($vote);
        $em->flush();

        return $this->json([
            'voted' => true,
            'total' => $voteRepo->countByAlert($alert)
        ], 201);
    }

    #[Route('/{id}/votes', name: 'votes_count', methods: ['GET'])]
    public function votesCount(
        Alert $alert,
        VoteRepository $voteRepo
    ): JsonResponse {
        $user  = $this->getUser();
        $total = $voteRepo->countByAlert($alert);
        $voted = false;

        if ($user instanceof User) {
            $voted = $voteRepo->findByAlertAndUser($alert, $user) !== null;
        }

        return $this->json(['total' => $total, 'voted' => $voted]);
    }

}