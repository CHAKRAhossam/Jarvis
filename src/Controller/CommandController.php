<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Knp\Component\Pager\PaginatorInterface;
use App\Repository\CommandRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Command;
use App\Form\CommandType;
use App\Form\CriteriaFormType;
use App\Service\ActionService;






#[Route('/command')]
class CommandController extends AbstractController
{
    private ActionService $actionService;

    public function __construct(ActionService $actionService)
    {
        $this->actionService = $actionService;
    }

    #[Route('/', name: 'command_index', methods: ['GET'])]
    public function index(Request $request, CommandRepository $commandRepository, PaginatorInterface $paginator): Response
    {
        // Pass the columns parameter for the Twig component
        $columnsForComponent = $commandRepository->getColumnsForComponent();

        $form = $this->createForm(CriteriaFormType::class, null, [
            'method' => 'GET',
            'action' => $this->generateUrl('command_index'),
            'columns' => $columnsForComponent, 
        ]);

       // Handle form submission
       $form->handleRequest($request);
       $criteria = [];
   
       if ($form->isSubmitted() && $form->isValid()) {
           $criteria = $form->getData()['criteria'];
       } else {
           // Manually parse query parameters if the form is not submitted
           $queryParams = $request->query->all();
   
           // Adjust your keys based on how your form fields are named
           $criteriaParams = $queryParams['criteria_form']['criteria'] ?? [];
           foreach ($criteriaParams as $param) {
               if (isset($param['column'], $param['condition'], $param['value'])) {
                   $criteria[] = [
                       'column' => $param['column'],
                       'condition' => $param['condition'],
                       'value' => $param['value'],
                   ];
               }
           }
       }
   

         $user = $this->getUser();

         if ($this->isGranted('ROLE_ADMIN')) {
             // Admins can see all commands
             
         } else {
             // Non-admins can only see their own commands
             $criteria[] = [
                 'column' => 'user',
                 'condition' => 'is',
                 'value' => $user->getId(),
             ];
             
         }
         $commands = $commandRepository->getFiltredCommands($criteria);

        $pagination = $paginator->paginate(
            $commands,
            $request->query->getInt('page', 1), // Current page number, defaults to 1
            5 // Number of items per page
        );

        return $this->render('command/index.html.twig', [
            'pagination' => $pagination,
            'columns' => $columnsForComponent,
            'form' => $form->createView(), // Pass the form to the view
        ]);
    }


    #[Route('/new', name: 'command_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $command = new Command();
        $form = $this->createForm(CommandType::class, $command);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $command->setCreatedAt(new \DateTimeImmutable());
            $user = $this->getUser();
            $command->setUser($user);
            if (empty($command->getPlanningDate())) {
                $command->setPlanningDate(null);
            }
            $entityManager->persist($command);
            $entityManager->flush();

            // Use the ActionService to create the Action entity
           $action = $this->actionService->createAction(
            $user,
            'Create command',
            'Command', // e.g., 'User'
            $command->getId() // ID of the entity related to this action
        );

            return $this->redirectToRoute('command_index');
        }

        return $this->render('command/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'command_show', methods: ['GET'])]
    public function show(Command $command, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        // Check if the command exists
        if (!$command) {
            throw $this->createNotFoundException('The command does not exist.');
        }

        // Check access
        if (!$this->isGranted('ROLE_ADMIN') && $command->getUser() !== $user) {
            throw $this->createAccessDeniedException('You do not have access to this command.');
        }

        return $this->render('command/show.html.twig', [
            'command' => $command,
        ]);
    }

    

    #[Route('/command/{id}/edit', name: 'command_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Command $command, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        // Check if the command exists
        if (!$command) {
            throw $this->createNotFoundException('The command does not exist.');
        }
    
        // Check access
        if (!$this->isGranted('ROLE_ADMIN') && $command->getUser() !== $user) {
            throw $this->createAccessDeniedException('You do not have access to this command.');
        }
    
        $form = $this->createForm(CommandType::class, $command);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Command has been updated successfully.');

             // Use the ActionService to create the Action entity
           $action = $this->actionService->createAction(
            $user,
            'Edit command',
            'Command', // e.g., 'User'
            $command->getId() );// ID of the entity related to this action
    
            return $this->redirectToRoute('command_index', [], Response::HTTP_SEE_OTHER);
        }
    
        return $this->render('command/edit.html.twig', [
            'command' => $command,
            'form' => $form->createView(),
        ]);
    }
    

    #[Route('/{id}', name: 'command_delete', methods: ['POST'])]
    public function delete(Request $request, Command $command, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$command->getId(), $request->request->get('_token'))) {
            $entityManager->remove($command);
            $entityManager->flush();
        }

        return $this->redirectToRoute('command_index', [], Response::HTTP_SEE_OTHER);
    }

}
