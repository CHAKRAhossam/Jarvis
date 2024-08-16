<?php

namespace App\Controller;

use App\Entity\Server;
use App\Form\ServerType;
use App\Repository\ServerRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\CriteriaFormType;


#[Route('/servers')]
class ServerController extends AbstractController
{
    #[Route('/', name: 'server_index')]
    public function index(Request $request, ServerRepository $serverRepository, PaginatorInterface $paginator): Response
    {
        $columnsForComponent = $serverRepository->getColumnsForComponent();

        // Creating the form
        $form = $this->createForm(CriteriaFormType::class, null, [
            'method' => 'GET',
            'action' => $this->generateUrl('server_index'),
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

        $server = $serverRepository->getFiltredServer($criteria);
        $query = $server->getQuery();

        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1), // Current page number, defaults to 1
            5 // Number of items per page
        );
        return $this->render('server/index.html.twig', [
            'pagination' => $pagination,
            'columns' => $columnsForComponent,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/new', name: 'server_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $server = new Server();
        $form = $this->createForm(ServerType::class, $server);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $server->setCreatedAt(new \DateTimeImmutable());
            $entityManager->persist($server);
            $entityManager->flush();

            return $this->redirectToRoute('server_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('server/new.html.twig', [
            'server' => $server,
            'form' => $form,
        ]);
    }

    #[Route('/show/{id}', name: 'server_show', methods: ['GET'])]
    public function show(int $id, ServerRepository $serverRepository): Response
    {
        $server = $serverRepository->find($id);
        if (!$server) {
            $this->addFlash('error', 'The server does not exist');
            return $this->redirectToRoute('server_index');
        }

        return $this->render('server/show.html.twig', [
            'server' => $server,
            'sites' => $server->getSites(),
        ]);
    }

    #[Route('/edit/{id}', name: 'server_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id, ServerRepository $serverRepository, EntityManagerInterface $entityManager): Response
    {
        $server = $serverRepository->find($id);

        if (!$server) {
            $this->addFlash('error', 'The server does not exist');
            return $this->redirectToRoute('server_index');
        }

        $form = $this->createForm(ServerType::class, $server);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('server_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('server/edit.html.twig', [
            'server' => $server,
            'form' => $form,
        ]);
    }

    #[Route('/delete/{id}', name: 'server_delete', methods: ['POST'])]
    public function delete(Request $request, int $id, ServerRepository $serverRepository,  EntityManagerInterface $entityManager): Response
    {
        $server = $serverRepository->find($id);
        if (!$server) {
            $this->addFlash('error', 'The server does not exist');
            return $this->redirectToRoute('server_index');
        }

        if ($this->isCsrfTokenValid('delete'.$server->getId(), $request->request->get('_token'))) {
            $now = new \DateTime();
            $server->setDeletedAt($now);

            
            
            $entityManager->flush();
            $this->addFlash('warning', 'server and hosted sites on it were deleted successfully.');
        }

        return $this->redirectToRoute('server_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/restore/{id}', name: 'server_restore', methods: ['POST'])]
    public function restore(Request $request, int $id, ServerRepository $serverRepository, EntityManagerInterface $entityManager): Response
    {
        $server = $serverRepository->find($id);   
        
        if (!$server) {
            $this->addFlash('error', 'The server does not exist');
            return $this->redirectToRoute('server_index');
        }

        if ($this->isCsrfTokenValid('restore'.$server->getId(), $request->request->get('_token'))) {
            
            $server->setDeletedAt(null);
            
            
            
            $entityManager->flush();
            $this->addFlash('success', 'Server and hosted sites on it were restored successfully.');
        }

        return $this->redirectToRoute('server_index', [], Response::HTTP_SEE_OTHER);
    }
}
