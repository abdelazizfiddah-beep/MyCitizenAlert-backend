<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\Tenant;
use App\Repository\TenantRepository;
use Symfony\Component\HttpFoundation\Request;

final class TenantResolver
{
    public function __construct(
        private readonly TenantRepository $tenantRepository,
    ) {}

    public function resolveFromRequest(Request $request): ?Tenant
    {
        return $this->tenantRepository->findOneBy(['slug' => 'demo', 'active' => true]);
    }
}
