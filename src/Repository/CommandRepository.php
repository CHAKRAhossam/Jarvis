<?php

namespace App\Repository;

use App\Entity\Command;
use App\Traits\FilterTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @method Command|null find($id, $lockMode = null, $lockVersion = null)
 * @method Command|null findOneBy(array $criteria, array $orderBy = null)
 * @method Command[]    findAll()
 * @method Command[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
/**
 * @extends ServiceEntityRepository<Command>
 */
class CommandRepository extends ServiceEntityRepository
{

    use  FilterTrait;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Command::class);
    }

    public function getFiltredCommands(array $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder('c');

        $nestedAttributes = [
            'user.firstName' => ['field' => 'u.firstName', 'join' => 'user', 'alias' => 'u'],
            'site.host' => ['field' => 's.host', 'join' => 'site', 'alias' => 's']
        ];

        $datetimeFields = ['createdAt', 'launchedAt', 'planningDate'];

        return $this->getFilteredResults($criteria, $qb, 'c', $nestedAttributes, $datetimeFields);
    }


    public function getColumnsForComponent(): array
    {
        return  [
            'command' => 'Command',
            'planningDate' => 'Planning Date',
            'logPath' => 'Log Path',
            'status' => 'Status',
            'user.firstName' => 'User',
            'site.host' => 'Site',
            'createdAt' => 'Created At',
            'launchedAt' => 'Lunched At'
        ];
    }

    public function findCommandsByDateRange(\DateTimeInterface $startDate, \DateTimeInterface $endDate,String $attribute): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.'.$attribute)
            ->where('c.'.$attribute.' BETWEEN :startDate AND :endDate')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }

    public function countByStatus($status, $user = null)
    {
        $qb = $this->createQueryBuilder('c')
            ->select('count(c.id)')
            ->where('c.status = :status')
            ->setParameter('status', $status);
    
        // Check if the user has ROLE_ADMIN
        if ($user && !$user->hasRole('ROLE_ADMIN')) {
            $qb->andWhere('c.user = :user')
               ->setParameter('user', $user);
        }
    
        return $qb->getQuery()
                  ->getSingleScalarResult();
    }
    
    
}
