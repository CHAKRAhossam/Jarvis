<?php

namespace App\Controller;

use App\Entity\Crontab;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Knp\Component\Pager\PaginatorInterface;
use App\Repository\CrontabRepository;

#[Route('/crontab')]

class CrontabController extends AbstractController
{
    #[Route('/', name: 'crontab_index', methods: ['GET','POST'])]
    public function index(Request $request, CrontabRepository $crontabRepository, PaginatorInterface $paginator): Response
    {
        $search = $request->query->get('search');
        $crontabs = $crontabRepository->getFiltedCrontabs($search);
        $query = $crontabs->getQuery();

        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1), // Current page number, defaults to 1
            5 // Number of items per page
        );

        return $this->render('crontabs/index.html.twig', [
            'pagination' => $pagination,
        ]);
    }

    #[Route('/{id}', name: 'crontab_show', methods: ['GET'])]
    public function show(Crontab $crontab): Response
    {
        return $this->render('crontabs/show.html.twig', [
            'crontab' => $crontab,
        ]);
    }

    #[Route('/{id}/edit', name: 'crontab_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Crontab $crontab, EntityManagerInterface $entityManager): Response
    {

    }

    #[Route('/{id}', name: 'crontab_delete', methods: ['POST'])]
    public function delete(Request $request, Crontab $crontab, EntityManagerInterface $entityManager): Response
    {

    }
}