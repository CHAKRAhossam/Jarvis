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
 *
 * @method User|null find($id, $lockMode = null, $lockVersion = null)
 * @method User|null findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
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
    
    
    /**
     * @return Users[] Returns an array of users objects
     */
    public function findAllActive()
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.deleted_at IS NULL')
            ->getQuery()
            ->getResult();
    }
}
