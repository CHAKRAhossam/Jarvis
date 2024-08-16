<?php

namespace App\Repository;

use App\Entity\Site;
use App\Entity\User;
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
     * @return Site[] 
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
        return $this->count([]);
    }

    public function findSitesWithCommandCounts(User $user): array
    {
        $queryBuilder = $this->createQueryBuilder('s')
            ->select('s.id, s.host, COUNT(c.id) as command_count')
            ->leftJoin('s.commands', 'c')
            ->groupBy('s.id');

        if ($user->hasRole('ROLE_ADMIN')) {
            // Admins see all commands
            return $queryBuilder
                ->getQuery()
                ->getResult();
        } elseif ($user->hasRole('ROLE_USER')) {
            // Users see only their own commands
            return $queryBuilder
                ->andWhere('c.user = :user')
                ->setParameter('user', $user)
                ->getQuery()
                ->getResult();
        }

        return [];
    }
    
    public function findSitesByDateRange(\DateTimeInterface $startDate, \DateTimeInterface $endDate,String $attribute): array
    {
        return $this->createQueryBuilder('s')
            ->select('s')
            ->where('s.'.$attribute. ' BETWEEN :startDate AND :endDate')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }

}
