<?php

namespace App\Repository;

use App\Entity\WorkflowInstance;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class WorkflowInstanceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WorkflowInstance::class);
    }

    public function findActiveInstances(): array
    {
        return $this->createQueryBuilder('wi')
            ->where('wi.status = :status')
            ->setParameter('status', 'active')
            ->orderBy('wi.startedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
