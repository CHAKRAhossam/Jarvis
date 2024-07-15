<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Knp\Component\Pager\PaginatorInterface;
use App\Repository\CommandRepository;
use App\Entity\Command;




#[Route('/command')]
class CommandController extends AbstractController
{

    #[Route('/', name: 'command_index', methods: ['GET'])]
    public function index(Request $request, CommandRepository $commandRepository, PaginatorInterface $paginator): Response
    {
        $search = $request->query->get('search');
        $queryBuilder = $commandRepository->createQueryBuilder('c');
    
        if ($search) {
            $queryBuilder
                ->where('c.command LIKE :search OR c.logPath LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }
    
        $query = $queryBuilder->getQuery();
    
        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1), // Current page number, defaults to 1
            5 // Number of items per page
        );
    
        return $this->render('command/index.html.twig', [
            'pagination' => $pagination,
        ]);
    }

    #[Route('/{id}', name: 'command_show', methods: ['GET'])]
    public function show(Command $command): Response
    {

    }

    #[Route('/{id}/edit', name: 'command_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Command $command, EntityManagerInterface $entityManager): Response
    {

    }

    #[Route('/{id}', name: 'command_delete', methods: ['POST'])]
    public function delete(Request $request, Command $command, EntityManagerInterface $entityManager): Response
    {

    }

}
