<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\DTO\RegisterDTO;
use App\Entity\User;
use App\Repository\TenantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/auth', name: 'api_auth_')]
final class AuthController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserPasswordHasherInterface $hasher,
        private readonly JWTTokenManagerInterface $jwtManager,
        private readonly TenantRepository $tenantRepository,
        private readonly ValidatorInterface $validator,
        private readonly UserProviderInterface $userProvider,
    ) {}

    #[Route('/register', name: 'register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

        $dto = new RegisterDTO(
            email: $data['email'] ?? '',
            password: $data['password'] ?? '',
            displayName: $data['displayName'] ?? '',
            tenantSlug: $data['tenantSlug'] ?? '',
            consentGiven: (bool) ($data['consentGiven'] ?? false),
        );

        $violations = $this->validator->validate($dto);
        if (count($violations) > 0) {
            return $this->json(['errors' => $this->formatViolations($violations)], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if (!$dto->consentGiven) {
            return $this->json(['error' => 'Le consentement RGPD est requis.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $tenant = $this->tenantRepository->findOneBy(['slug' => $dto->tenantSlug, 'active' => true]);
        if ($tenant === null) {
            return $this->json(['error' => 'Territoire inconnu.'], Response::HTTP_NOT_FOUND);
        }

        $user = new User();
        $user->setEmail($dto->email);
        $user->setDisplayName($dto->displayName);
        $user->setTenant($tenant);
        $user->setConsentGiven(true);
        $user->setConsentAt(new \DateTimeImmutable());
        $user->setPassword($this->hasher->hashPassword($user, $dto->password));

        $this->em->persist($user);
        $this->em->flush();

        return $this->json([
            'token' => $this->jwtManager->create($user),
            'user' => $this->serializeUser($user),
        ], Response::HTTP_CREATED);
    }

    #[Route('/login', name: 'login', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        if ($email === '' || $password === '') {
            return $this->json(['error' => 'Email et mot de passe requis.'], Response::HTTP_BAD_REQUEST);
        }

        try {
            /** @var User $user */
            $user = $this->userProvider->loadUserByIdentifier($email);
        } catch (\Throwable $e) {
            throw new AuthenticationException('Identifiants invalides.');
        }

        if (!$this->hasher->isPasswordValid($user, $password)) {
            throw new AuthenticationException('Identifiants invalides.');
        }

        return $this->json([
            'token' => $this->jwtManager->create($user),
            'user' => $this->serializeUser($user),
        ]);
    }

    #[Route('/me', name: 'me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->json(['error' => 'Non authentifié.'], Response::HTTP_UNAUTHORIZED);
        }

        return $this->json(['user' => $this->serializeUser($user)]);
    }

    private function serializeUser(User $user): array
    {
        return [
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'displayName' => $user->getDisplayName(),
            'roles' => $user->getRoles(),
            'tenantId' => $user->getTenant()->getId(),
            'tenantSlug' => $user->getTenant()->getSlug(),
        ];
    }

    private function formatViolations(mixed $violations): array
    {
        $errors = [];
        foreach ($violations as $v) {
            $errors[$v->getPropertyPath()] = $v->getMessage();
        }
        return $errors;
    }
}
