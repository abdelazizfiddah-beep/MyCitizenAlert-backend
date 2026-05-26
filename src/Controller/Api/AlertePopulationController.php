<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Entity\AlertePopulation;
use App\Repository\AlertePopulationRepository;
use App\Repository\TenantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/alertes-population', name: 'api_alertes_population_')]
final class AlertePopulationController extends AbstractController
{
    public function __construct(
        private readonly AlertePopulationRepository $repo,
        private readonly TenantRepository $tenantRepo,
        private readonly EntityManagerInterface $em,
    ) {}

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $tenant  = $this->tenantRepo->findOneBy(['slug' => 'mairie-demo']);
        $alertes = $this->repo->findActiveByTenant($tenant);
        return $this->json(['data' => array_map($this->serialize(...), $alertes)]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $tenant = $this->tenantRepo->findOneBy(['slug' => 'mairie-demo']);
        $data   = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

        $alerte = new AlertePopulation();
        $alerte->setTitre($data['titre'] ?? 'Alerte');
        $alerte->setMessage($data['message'] ?? '');
        $alerte->setType($data['type'] ?? 'information');
        $alerte->setNiveau($data['niveau'] ?? 'modere');
        $alerte->setEmetteur($data['emetteur'] ?? 'Mairie');
        $alerte->setZone($data['zone'] ?? null);
        $alerte->setLat($data['lat'] ?? null);
        $alerte->setLng($data['lng'] ?? null);
        $alerte->setRayon($data['rayon'] ?? null);
        $alerte->setPhotos($data['photos'] ?? []);
        $alerte->setDescriptionPhysique($data['descriptionPhysique'] ?? null);
        $alerte->setVehicule($data['vehicule'] ?? null);
        $alerte->setContactDedie($data['contactDedie'] ?? null);
        $alerte->setDernierLieuVu($data['dernierLieuVu'] ?? null);
        $alerte->setTenant($tenant);

        if (!empty($data['expiresIn'])) {
            $alerte->setExpiresAt(
                new \DateTimeImmutable('+' . $data['expiresIn'] . ' hours')
            );
        }

        $this->em->persist($alerte);
        $this->em->flush();

        return $this->json(['data' => $this->serialize($alerte)], Response::HTTP_CREATED);
    }

    #[Route('/{id}/desactiver', name: 'desactiver', methods: ['PATCH'])]
    public function desactiver(AlertePopulation $alerte): JsonResponse
    {
        $alerte->setActive(false);
        $this->em->flush();
        return $this->json(['data' => $this->serialize($alerte)]);
    }

    private function serialize(AlertePopulation $a): array
    {
        return [
            'id'                   => $a->getId(),
            'type'                 => $a->getType(),
            'niveau'               => $a->getNiveau(),
            'titre'                => $a->getTitre(),
            'message'              => $a->getMessage(),
            'zone'                 => $a->getZone(),
            'lat'                  => $a->getLat(),
            'lng'                  => $a->getLng(),
            'rayon'                => $a->getRayon(),
            'emetteur'             => $a->getEmetteur(),
            'active'               => $a->isActive(),
            'photos'               => $a->getPhotos() ?? [],
            'descriptionPhysique'  => $a->getDescriptionPhysique(),
            'vehicule'             => $a->getVehicule(),
            'contactDedie'         => $a->getContactDedie(),
            'dernierLieuVu'        => $a->getDernierLieuVu(),
            'createdAt'            => $a->getCreatedAt()->format(\DateTimeInterface::ATOM),
            'expiresAt'            => $a->getExpiresAt()?->format(\DateTimeInterface::ATOM),
        ];
    }
}
