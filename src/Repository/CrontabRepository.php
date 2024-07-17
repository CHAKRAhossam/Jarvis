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
        $crontabs = $this->createQueryBuilder('c');

        if ($search) {
            $crontabs->Where($crontabs->expr()->like('c.name', ':search'))
                ->setParameter('search', '%' . $search . '%');
        }

        return $crontabs;
    }

    #[Route('/{id}', name: 'crontab_show', methods: ['GET'])]
    public function show(Command $command): Response
    {

    }

    #[Route('/{id}/edit', name: 'crontab_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Command $command, EntityManagerInterface $entityManager): Response
    {

    }

    #[Route('/{id}', name: 'crontab_delete', methods: ['POST'])]
    public function delete(Request $request, Command $command, EntityManagerInterface $entityManager): Response
    {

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
