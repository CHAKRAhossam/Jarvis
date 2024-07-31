<?php

namespace App\Repository;

use App\Entity\Server;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;
use App\Traits\FilterTrait;


/**
 * @extends ServiceEntityRepository<Server>
 */
class ServerRepository extends ServiceEntityRepository
{
    use  FilterTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Server::class);
    }

    public function getFiltredServer(array $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder('s');

        $nestedAttributes = [];

        $datetimeFields = [];

        return $this->getFilteredResults($criteria, $qb, 's', $nestedAttributes, $datetimeFields);
    }


    public function getColumnsForComponent(): array
    {
        return [
            'host' => 'Host'
            
        ];
    }

    /**
     * @return Server[] Returns an array of Server objects
     */
    public function findAllActive()
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.deleted_at IS NULL')
            ->getQuery()
            ->getResult();
    }

    public function countServers(): int
    {
        return $this->createQueryBuilder('s')
            ->select('count(s.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

}
