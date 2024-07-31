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






#[Route('/command')]
class CommandController extends AbstractController
{

    #[Route('/', name: 'command_index', methods: ['GET'])]
    public function index(Request $request, CommandRepository $commandRepository, PaginatorInterface $paginator): Response
    {
        $form = $this->createForm(CriteriaFormType::class, null, [
            'method' => 'GET',
            'action' => $this->generateUrl('command_index'),
        ]);

         // Retrieve all the query parameters
         $queryParams = $request->query->all();
         $columnsParam = $queryParams['column'] ?? [];
         $conditionsParam = $queryParams['condition'] ?? [];
         $valuesParam = $queryParams['value'] ?? [];
 
         $criteria = [];
         foreach ($columnsParam as $index => $column) {
             if (isset($conditionsParam[$index]) && isset($valuesParam[$index])) {
                 $criteria[] = [
                     'column' => $column,
                     'condition' => $conditionsParam[$index],
                     'value' => $valuesParam[$index],
                 ];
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
        //$commands=$this->getUser()->getCommands();
        //$query = $commands->getQuery();

        $pagination = $paginator->paginate(
            $commands,
            $request->query->getInt('page', 1), // Current page number, defaults to 1
            5 // Number of items per page
        );

        // Pass the columns parameter for the Twig component
        $columnsForComponent = $commandRepository->getColumnsForComponent();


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

            return $this->redirectToRoute('command_index');
        }

        return $this->render('command/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'command_show', methods: ['GET'])]
    public function show(Command $command): Response
    {
        return $this->render('command/show.html.twig', [
            'command' => $command,
        ]);
    }

    #[Route('/command/{id}/edit', name: 'command_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Command $command, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CommandType::class, $command);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Command has been updated successfully.');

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
