<?php
// src/Service/ActionService.php
namespace App\Service;

use App\Entity\Actions;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class ActionService
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function createAction(User $user, string $actionDescription, string $entity, int $entityId): Actions
    {
        // Create a new Action entity and set its properties
        $action = new Actions();
        $action->setDate(new \DateTime()); // Current date and time
        $action->setAction($actionDescription);
        $action->setEntity($entity);
        $action->setUser($user);
        $action->setEntityId($entityId);

        // Persist the Action entity
        $this->entityManager->persist($action);

        // Flush to write to the database
        $this->entityManager->flush();

        return $action;
    }
}
