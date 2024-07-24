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

    public function getFiltredCrontabs(array $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder('c')
                   ->leftJoin('c.server', 'r')
                   ->leftJoin('c.site', 's')
                   ->addSelect('r', 's');
    
        foreach ($criteria as $index => $criterion) {
            if (!isset($criterion['column'], $criterion['condition'], $criterion['value'])) {
                continue;
            }
    
            $parameterName = 'param' . $index;
            $field = '';
    
            // Handle nested attributes for user and site
            switch ($criterion['column']) {
                case 'user.firstName':
                    $field = 'r.host';
                    break;
                case 'site.host':
                    $field = 's.host';
                    break;
                default:
                    $field = 'c.' . $criterion['column'];
                    break;
            }
    
            // Handle datetime fields
            if (in_array($criterion['column'], ['timing'])) {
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
                    if (in_array($criterion['column'], ['timing'])) {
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
}
