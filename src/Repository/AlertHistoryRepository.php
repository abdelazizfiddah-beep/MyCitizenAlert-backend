<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Alert;
use App\Entity\AlertHistory;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class AlertHistoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AlertHistory::class);
    }

    public function findByAlert(Alert $alert): array
    {
        return $this->createQueryBuilder('h')
            ->where('h.alert = :alert')
            ->setParameter('alert', $alert)
            ->orderBy('h.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
