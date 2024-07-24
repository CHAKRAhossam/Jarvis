<?php

namespace App\Repository;

use App\Entity\Server;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;


/**
 * @extends ServiceEntityRepository<Server>
 */
class ServerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Server::class);
    }
    public function getFiltredServer(array $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder('s');

        foreach ($criteria as $index => $criterion) {
            if (!isset($criterion['column'], $criterion['condition'], $criterion['value'])) {
                continue;
            }

            $parameterName = 'param' . $index;
            $field = 's.' . $criterion['column'];

            switch ($criterion['condition']) {
                case 'is':
                    $qb->andWhere($field . ' = :' . $parameterName);
                    break;
                case 'is_not':
                    $qb->andWhere($field . ' != :' . $parameterName);
                    break;
                case 'contains':
                    $qb->andWhere($field . ' LIKE :' . $parameterName);
                    $criterion['value'] = '%' . $criterion['value'] . '%';
                    break;
                default:
                    throw new \InvalidArgumentException('Unsupported condition: ' . $criterion['condition']);
            }

            $qb->setParameter($parameterName, $criterion['value']);
        }

        return $qb;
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

}
