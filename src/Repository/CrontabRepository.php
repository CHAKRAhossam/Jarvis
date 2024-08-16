<?php

namespace App\Repository;

use App\Entity\Crontab;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use App\Traits\FilterTrait;

/**
 * @extends ServiceEntityRepository<Crontab>
 */
class CrontabRepository extends ServiceEntityRepository
{

    use  FilterTrait;


    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Crontab::class);
    }

 public function getFiltredCrontabs(array $criteria): QueryBuilder
 {
     $qb = $this->createQueryBuilder('cr');

     $nestedAttributes = [
         'site.host' => ['field' => 's.host', 'join' => 'site', 'alias' => 's'],
         'server.host' => ['field' => 'r.host', 'join' => 'server', 'alias' => 'r']

     ];

     $datetimeFields = ['timing'];

     return $this->getFilteredResults($criteria, $qb, 'cr', $nestedAttributes, $datetimeFields);
 }


    public function getColumnsForComponent(): array
    {
        return [
            'cmdLine' => 'Command Line',
            'logPath' => 'Log Path',
            'server.host' => 'Server Host',
            'timing' => 'Timing',
            'site.host' => 'Site Host',
            'defaultUser' => 'Default User',
        ];
    }

    public function findCrontabByDateRange(\DateTimeInterface $startDate, \DateTimeInterface $endDate,String $attribute): array
    {
        return $this->createQueryBuilder('s')
            ->select('s')
            ->where('s.'.$attribute.' BETWEEN :startDate AND :endDate')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }
}
