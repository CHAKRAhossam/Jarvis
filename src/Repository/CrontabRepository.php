<?php

namespace App\Repository;

use App\Entity\Crontab;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Crontab>
 */
class CrontabRepository extends ServiceEntityRepository
{

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Crontab::class);
    }

    public function getFiltedCrontabs(?string $search): QueryBuilder
    {
        $crontabs = $this->createQueryBuilder('c')
            ->leftJoin('c.site', 's') // Join the Site table
            ->addSelect('s'); // Select the Site data

        if ($search) {
            $crontabs
                ->where(' s.host LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        return $crontabs;

    }


    //    /**
    //     * @return Crontab[] Returns an array of Crontab objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Crontab
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
