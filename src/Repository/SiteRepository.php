<?php

namespace App\Repository;

use App\Entity\Site;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Query;

use Doctrine\ORM\QueryBuilder;


/**
 * @extends ServiceEntityRepository<Site>
 */
class SiteRepository extends ServiceEntityRepository
{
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
        $queryBuilder = $this->createQueryBuilder('s');

        if ($search) {
            $queryBuilder
                ->where('s.plateform LIKE :search OR s.host LIKE :search') // Adjust fields as necessary
                ->setParameter('search', '%' . $search . '%');
        }

        return $queryBuilder->getQuery();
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

    public function getColumnsForComponent(): array
    {
        return  [
            'server_path' => 'Server Path',
            'host' => 'Host',
            'plateform' => 'Platform',
            'server.host' => 'Server'
        ];
    }
    
}
