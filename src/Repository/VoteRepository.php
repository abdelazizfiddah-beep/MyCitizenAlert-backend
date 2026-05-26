<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Alert;
use App\Entity\User;
use App\Entity\Vote;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class VoteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vote::class);
    }

    public function countByAlert(Alert $alert): int
    {
        return (int) $this->createQueryBuilder('v')
            ->select('COUNT(v.id)')
            ->where('v.alert = :alert')
            ->setParameter('alert', $alert)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findByAlertAndUser(Alert $alert, User $user): ?Vote
    {
        return $this->findOneBy(['alert' => $alert, 'user' => $user]);
    }
}
