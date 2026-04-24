<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Alert;
use App\Entity\AlertStatus;
use App\Entity\Tenant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class AlertRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Alert::class);
    }

    public function findByTenantPaginated(
        Tenant $tenant,
        int $page,
        int $limit,
        ?AlertStatus $status,
        ?int $categoryId,
    ): array {
        $qb = $this->createQueryBuilder('a')
            ->addSelect('c', 'p')
            ->join('a.category', 'c')
            ->join('a.priority', 'p')
            ->where('a.tenant = :tenant')
            ->andWhere('a.online = true')
            ->setParameter('tenant', $tenant)
            ->orderBy('a.createdAt', 'DESC');

        if ($status !== null) {
            $qb->andWhere('a.status = :status')->setParameter('status', $status->value);
        }

        if ($categoryId !== null) {
            $qb->andWhere('a.category = :category')->setParameter('category', $categoryId);
        }

        $total = (clone $qb)->select('COUNT(a.id)')->getQuery()->getSingleScalarResult();

        $items = $qb
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return ['items' => $items, 'total' => (int) $total];
    }

    public function existsNearby(
        float $lat,
        float $lng,
        float $radiusMeters,
        int $categoryId,
        int $tenantId,
        \DateTimeImmutable $since,
        array $excludedStatuses,
    ): bool {
        $latDelta = $radiusMeters / 111320;
        $lngDelta = $radiusMeters / (111320 * cos(deg2rad($lat)));

        $result = $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->where('a.tenant = :tenantId')
            ->andWhere('a.category = :categoryId')
            ->andWhere('a.createdAt >= :since')
            ->andWhere('a.status NOT IN (:excluded)')
            ->andWhere('a.lat BETWEEN :latMin AND :latMax')
            ->andWhere('a.lng BETWEEN :lngMin AND :lngMax')
            ->setParameter('tenantId', $tenantId)
            ->setParameter('categoryId', $categoryId)
            ->setParameter('since', $since)
            ->setParameter('excluded', $excludedStatuses)
            ->setParameter('latMin', $lat - $latDelta)
            ->setParameter('latMax', $lat + $latDelta)
            ->setParameter('lngMin', $lng - $lngDelta)
            ->setParameter('lngMax', $lng + $lngDelta)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $result > 0;
    }

    public function findSlaBreached(\DateTimeImmutable $now): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.slaDueAt < :now')
            ->andWhere('a.status NOT IN (:done)')
            ->andWhere('a.online = true')
            ->setParameter('now', $now)
            ->setParameter('done', [AlertStatus::Resolved->value, AlertStatus::Rejected->value])
            ->getQuery()
            ->getResult();
    }

    public function findToArchive(\DateTimeImmutable $before): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.resolvedAt IS NOT NULL')
            ->andWhere('a.resolvedAt < :before')
            ->andWhere('a.archivedAt IS NULL')
            ->setParameter('before', $before)
            ->getQuery()
            ->getResult();
    }
}
