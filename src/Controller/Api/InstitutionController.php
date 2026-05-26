<?php
declare(strict_types=1);
namespace App\Controller\Api;
use App\Repository\InstitutionRepository;
use App\Repository\TenantRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/institutions', name: 'api_institutions_')]
final class InstitutionController extends AbstractController
{
    public function __construct(
        private readonly InstitutionRepository $institutionRepository,
        private readonly TenantRepository $tenantRepository,
    ) {}

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $tenant = $this->tenantRepository->findOneBy(['slug' => 'mairie-demo']);
        $institutions = $this->institutionRepository->findBy(['tenant' => $tenant]);

        return $this->json([
            'data' => array_map(fn($i) => [
                'id'    => $i->getId(),
                'name'  => $i->getName(),
                'type'  => $i->getType(),
                'phone' => $i->getPhone(),
                'email' => $i->getEmail(),
            ], $institutions)
        ]);
    }
}
