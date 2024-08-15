<?php

namespace App\Repository;

use App\Entity\Action;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Action>
 */
class ActionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Action::class);
    }
    public function findAllActions(): array
    {
        return $this->findBy([], ['date' => 'DESC']); // Fetch all Action ordered by date descending
    }

    public function findActionsByUser(int $userId)
    {
        return $this->createQueryBuilder('a')
            ->where('a.user = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('a.date', 'DESC')
            ->getQuery()
            ->getResult();
    }



}
