<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Entity\Tenant;
use App\Repository\AlertRepository;
use App\Service\DuplicateDetector;
use PHPUnit\Framework\TestCase;

class DuplicateDetectorTest extends TestCase
{
    public function testNoDuplicateWhenRepositoryReturnsFalse(): void
    {
        $repo = $this->createMock(AlertRepository::class);
        $repo->method('existsNearby')->willReturn(false);

        $detector = new DuplicateDetector($repo);
        $tenant   = new Tenant();

        self::assertFalse($detector->isDuplicate(48.8566, 2.3522, 1, $tenant));
    }

    public function testDuplicateWhenRepositoryReturnsTrue(): void
    {
        $repo = $this->createMock(AlertRepository::class);
        $repo->method('existsNearby')->willReturn(true);

        $detector = new DuplicateDetector($repo);
        $tenant   = new Tenant();

        self::assertTrue($detector->isDuplicate(48.8566, 2.3522, 1, $tenant));
    }
}
