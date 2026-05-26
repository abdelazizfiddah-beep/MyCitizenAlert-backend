<?php

declare(strict_types=1);

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class HealthController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em
    ) {}

    #[Route('/health', name: 'health', methods: ['GET'])]
    public function health(): JsonResponse
    {
        $checks = [
            'status'    => 'ok',
            'timestamp' => (new \DateTimeImmutable())->format(\DateTimeInterface::ATOM),
            'version'   => '1.0.0',
            'checks'    => [
                'database' => $this->checkDatabase(),
                'php'      => $this->checkPhp(),
            ]
        ];

        $status = $checks['checks']['database']['status'] === 'ok' ? 200 : 503;

        return new JsonResponse($checks, $status);
    }

    private function checkDatabase(): array
    {
        try {
            $this->em->getConnection()->executeQuery('SELECT 1');
            return ['status' => 'ok', 'message' => 'Database connected'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Database unreachable'];
        }
    }

    private function checkPhp(): array
    {
        return [
            'status'  => 'ok',
            'version' => PHP_VERSION,
            'memory'  => round(memory_get_usage(true) / 1024 / 1024, 2) . 'MB'
        ];
    }
}
