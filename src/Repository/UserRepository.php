<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    public function getFiltredUsers(array $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder('u');

        foreach ($criteria as $index => $criterion) {
            if (!isset($criterion['column'], $criterion['condition'], $criterion['value'])) {
                continue;
            }

            $parameterName = 'param' . $index;

            switch ($criterion['condition']) {
                case 'is':
                    $qb->andWhere('u.' . $criterion['column'] . ' = :' . $parameterName);
                    break;
                case 'is_not':
                    $qb->andWhere('u.' . $criterion['column'] . ' != :' . $parameterName);
                    break;
                case 'contains':
                    $qb->andWhere('u.' . $criterion['column'] . ' LIKE :' . $parameterName);
                    $criterion['value'] = '%' . $criterion['value'] . '%';
                    break;
            }

            $qb->setParameter($parameterName, $criterion['value']);
        }

        return $qb;
    }


/*    public function searchUsers(array $conditions, array $values)
    {
        $qb = $this->createQueryBuilder('u');

        foreach ($conditions as $column => $condition) {
            if ($condition === 'is') {
                $qb->andWhere("u.$column = :$column");
            } elseif ($condition === 'is_not') {
                $qb->andWhere("u.$column != :$column");
            } elseif ($condition === 'contains') {
                $qb->andWhere("u.$column LIKE :$column");
                $values[$column] = '%' . $values[$column] . '%';
            }

            $qb->setParameter($column, $values[$column]);
        }

        return $qb->getQuery()->getResult();
    }

    //when form is submited  the form is
    /*
     'condition' => [
        'first_name' => 'contains',
        'last_name' => 'is',
        'email' => 'is_not',
    ],
    'value' => [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'example@example.com',
    ],
        */
}
