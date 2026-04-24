<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\AlertStatus;
use App\Entity\Tenant;
use App\Repository\AlertRepository;

final class DuplicateDetector
{
    private const RADIUS_METERS = 100;
    private const WINDOW_HOURS = 24;

    public function __construct(
        private readonly AlertRepository $alertRepository,
    ) {}

    public function isDuplicate(float $lat, float $lng, int $categoryId, Tenant $tenant): bool
    {
        $since = new \DateTimeImmutable(sprintf('-%d hours', self::WINDOW_HOURS));
        $excludedStatuses = [AlertStatus::Resolved->value, AlertStatus::Rejected->value];

        return $this->alertRepository->existsNearby(
            $lat,
            $lng,
            self::RADIUS_METERS,
            $categoryId,
            $tenant->getId(),
            $since,
            $excludedStatuses,
        );
    }
}
