<?php
// src/Service/Actionervice.php
namespace App\Service;

use App\Entity\Action;
use App\Entity\Command;
use App\Entity\Crontab;


use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class ActionService
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function createAction(User $user, string $actionDescription, string $entity, int $entityId): Action
    {
        // Create a new Action entity and set its properties
        $action = new Action();
        $action->setDate(new \DateTime()); // Current date and time
        $action->setAction($actionDescription);
        $action->setEntity($entity);
        $action->setUser($user);
        $action->setEntityId($entityId);
        $action->setStatus("Not approved");


        // Persist the Action entity
        $this->entityManager->persist($action);

        // Flush to write to the database
        $this->entityManager->flush();

        return $action;
    }

    public function approveAction(Action $action): void
    {
        $action->setStatus("Approved");

         // Check if the entity is "Command" i'll add another one for crontab here
         if ($action->getEntity() === 'Command') {
            // Fetch the Command entity by the entity_id
            $command = $this->entityManager->getRepository(Command::class)->find($action->getEntityId());

            if ($command) {
                // Update the status to "done"
                $command->setStatus('done');
                $this->entityManager->persist($command);
            }
        }else{
            $crontab = $this->entityManager->getRepository(Crontab::class)->find($action->getEntityId());

            if ($crontab) {
                // Update the status to "done"
                $crontab->setStatus('done');
                $this->entityManager->persist($crontab);
            }
        }
        $this->entityManager->persist($action);

        // Flush to apply the changes
        $this->entityManager->flush();
    }

    public function rejectAction(Action $action ,?string $comment ): void
    {
        $action->setStatus("Rejected");
         $comment = $comment ?? 'No comment'; // Use 'No comment' if $comment is null

        $action->setComment($comment); // Save the comment with the action

         // Check if the entity is "Command" same here
         if ($action->getEntity() === 'Command') {
            // Fetch the Command entity by the entity_id
            $command = $this->entityManager->getRepository(Command::class)->find($action->getEntityId());

            if ($command) {
                // Update the status to "done"
                $command->setStatus('rejected');
                $this->entityManager->persist($command);
            }
        }else{
            $crontab = $this->entityManager->getRepository(Crontab::class)->find($action->getEntityId());

            if ($crontab) {
                // Update the status to "done"
                $crontab->setStatus('rejected');
                $this->entityManager->persist($crontab);
            }
        }
        // Flush to apply the changes
        $this->entityManager->flush();
    }
}
