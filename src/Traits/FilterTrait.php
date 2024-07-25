<?php

namespace App\Traits;

use Doctrine\ORM\QueryBuilder;

trait FilterTrait
{
    public function getFilteredResults(
        array $criteria, 
        QueryBuilder $qb, 
        string $alias, 
        array $nestedAttributes = [], 
        array $datetimeFields = []
    ): QueryBuilder {
        foreach ($criteria as $index => $criterion) {
            if (!isset($criterion['column'], $criterion['condition'], $criterion['value'])) {
                continue;
            }

            $parameterName = 'param' . $index;
            $field = '';

            // Handle joined columns aka nestedAttributes
            if (array_key_exists($criterion['column'], $nestedAttributes)) {
                $field = $nestedAttributes[$criterion['column']]['field'];
                $qb->leftJoin($alias . '.' . $nestedAttributes[$criterion['column']]['join'], $nestedAttributes[$criterion['column']]['alias'])
                   ->addSelect($nestedAttributes[$criterion['column']]['alias']);
            } else {
                $field = $alias . '.' . $criterion['column'];
            }

            // Handle datetime fields if exits
            if (in_array($criterion['column'], $datetimeFields)) {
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
                    if (in_array($criterion['column'], $datetimeFields)) {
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

