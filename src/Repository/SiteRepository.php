<?php

namespace App\Repository;

use App\Entity\Site;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Query;
use App\Traits\FilterTrait;

use Doctrine\ORM\QueryBuilder;


/**
 * @extends ServiceEntityRepository<Site>
 */
class SiteRepository extends ServiceEntityRepository
{
    use  FilterTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Site::class);
    }
    /**
     * Get sites with optional search query.
     *
     * @param string|null $search
     * @return Query
     */
    public function getFiltredSites(array $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder('s');

        $nestedAttributes = [
            'server.host' => ['field' => 'sr.host', 'join' => 'server', 'alias' => 'sr']
        ];

        $datetimeFields = [];

        return $this->getFilteredResults($criteria, $qb, 's', $nestedAttributes, $datetimeFields);
    }

    public function getColumnsForComponent(): array
    {
        return  [
            'server_path' => 'Server Path',
            'host' => 'Host',
            'plateform' => 'Platform',
            'server.host' => 'Server'
        ];
    }

     /**
     * @return Site[] Returns an array of site objects
     */
    public function findAllActive()
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.deleted_at IS NULL')
            ->getQuery()
            ->getResult();
    }

    public function countSites(): int
    {
        return $this->createQueryBuilder('s')
            ->select('count(s.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findSitesWithCommandCounts(): array
    {
        return $this->createQueryBuilder('s')
            ->select('s.id, s.host, COUNT(c.id) as command_count')
            ->leftJoin('s.commands', 'c') // Assuming 'commands' is the property name in the Site entity
            ->groupBy('s.id')
            ->getQuery()
            ->getResult();
    }
    
}
