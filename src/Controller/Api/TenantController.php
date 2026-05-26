<?php
declare(strict_types=1);
namespace App\Controller\Api;
use App\Repository\TenantRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/tenants', name: 'api_tenants_')]
final class TenantController extends AbstractController
{
    public function __construct(
        private readonly TenantRepository $tenantRepository
    ) {}

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $tenants = $this->tenantRepository->findAll();
        return $this->json([
            'data' => array_map(fn($t) => [
                'id'        => $t->getId(),
                'slug'      => $t->getSlug(),
                'name'      => $t->getName(),
                'subdomain' => $t->getSubdomain(),
            ], $tenants)
        ]);
    }
}
