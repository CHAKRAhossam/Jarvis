<?php

namespace App\Controller;

use App\Entity\Crontab;
use App\Form\CronType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Knp\Component\Pager\PaginatorInterface;
use App\Repository\CrontabRepository;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/crontab')]
class CrontabController extends AbstractController
{
    #[Route('/', name: 'crontab_index', methods: ['GET'])]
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

    #[Route('/new', name: 'crontab_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $crontab = new Crontab();
        $form = $this->createForm(CronType::class, $crontab);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $entityManager->persist($crontab);
            $entityManager->flush();

            return $this->redirectToRoute('crontab_index');
        }

        return $this->render('crontabs/new.html.twig', [
            'form' => $form->createView(),
            'is_edit' => false,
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
        $form = $this->createForm(CronType::class, $crontab);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('crontab_index');
        }

        return $this->render('crontabs/new.html.twig', [
            'form' => $form->createView(),
            'is_edit' => true,
        ]);
    }

    #[Route('/{id}/delete', name: 'crontab_delete', methods: ['POST'])]
    public function delete(Request $request, Crontab $crontab, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $crontab->getId(), $request->request->get('_token'))) {
            $entityManager->remove($crontab);
            $entityManager->flush();
        }

        return $this->redirectToRoute('crontab_index');
    }
}
