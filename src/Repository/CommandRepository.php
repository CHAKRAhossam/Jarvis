<?php

namespace App\Repository;

use App\Entity\Command;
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
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Command::class);
    }

    public function getFiltredCommands(array $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder('c')
                   ->leftJoin('c.user', 'u')
                   ->leftJoin('c.site', 's')
                   ->addSelect('u', 's');
    
        foreach ($criteria as $index => $criterion) {
            if (!isset($criterion['column'], $criterion['condition'], $criterion['value'])) {
                continue;
            }
    
            $parameterName = 'param' . $index;
            $field = '';
    
            // Handle nested attributes for user and site
            switch ($criterion['column']) {
                case 'user.firstName':
                    $field = 'u.firstName';
                    break;
                case 'site.host':
                    $field = 's.host';
                    break;
                default:
                    $field = 'c.' . $criterion['column'];
                    break;
            }
    
            // Handle datetime fields
            if (in_array($criterion['column'], ['createdAt', 'launchedAt', 'planningDate'])) {
                $criterion['value'] = new \DateTimeImmutable($criterion['value']);
            }
    
            switch ($criterion['condition']) {
                case 'is':
                    $qb->andWhere($field . ' = :' . $parameterName);
                    break;
                case 'is_not':
                    $qb->andWhere($field . ' != :' . $parameterName);
                    break;
                case 'contains':
                    if (in_array($criterion['column'], ['createdAt', 'launchedAt', 'planningDate'])) {
                        // Format the date to 'Y-m-d' and convert it to string
                        $dateString = $criterion['value']->format('Y-m-d');
                        $qb->andWhere($field . ' LIKE :' . $parameterName);
                        $criterion['value'] = '%' . $dateString . '%';
                    } else {
                        $qb->andWhere($field . ' LIKE :' . $parameterName);
                        $criterion['value'] = '%' . $criterion['value'] . '%';
                    }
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

    
}
