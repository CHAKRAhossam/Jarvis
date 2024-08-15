<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ActionRepository;
use App\Service\ActionService;
use App\Service\CrontabService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;


#[Route('/actions')]

class ActionController extends AbstractController
{
    private ActionService $actionService;
    private CrontabService $crontabService;

    public function __construct(ActionService $actionService ,CrontabService $crontabService)
    {
        $this->actionService = $actionService;
        $this->crontabService = $crontabService;
    }

    #[Route('/notifications', name: 'action_list')]
    public function notify(ActionRepository $actionRepository): Response
    {
        // Fetch actions using the repository method
        $actions = $actionRepository->findLatestActions();

        return $this->render('actions/notification.html.twig', [
            'actions' => $actions,
        ]);
    }
    #[Route('/', name: 'action_index')]
    public function index(ActionRepository $actionRepository, PaginatorInterface $paginator, Request $request): Response
    {
        // Fetch actions using the repository method
        $queryBuilder = $actionRepository->findAllActions();
    
        // Paginate the results
        $pagination = $paginator->paginate(
            $queryBuilder, // Query or query builder
            $request->query->getInt('page', 1), // Current page number, defaults to 1
            5 // Number of items per page
        );
    
        return $this->render('actions/index.html.twig', [
            'pagination' => $pagination,
        ]);
    }



    #[Route('/approve/{id}', name: 'action_approve', methods: ['POST'])]
    public function approve(int $id, ActionRepository $actionsRepository): Response
    {
        $action = $actionsRepository->find($id);

        if ($action) {
            $this->actionService->approveAction($action);
            // $this->crontabService->clearAndRepopulateCronFiles();

        }

        return $this->redirectToRoute('action_index');
    }

    #[Route('/reject/{id}', name: 'action_reject', methods: ['POST'])]
    public function reject(int $id, ActionRepository $actionsRepository): Response
    {
        $action = $actionsRepository->find($id);

        if ($action) {
            $this->actionService->rejectAction($action);
        }

        return $this->redirectToRoute('action_index');
    }
}
