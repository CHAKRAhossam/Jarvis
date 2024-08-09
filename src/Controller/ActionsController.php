<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ActionsRepository;


class ActionsController extends AbstractController
{
    #[Route('/actions', name: 'action_list')]
    public function list(ActionsRepository $actionRepository): Response
    {
        // Fetch actions using the repository method
        $actions = $actionRepository->findAllActions();

        return $this->render('actions/index.html.twig', [
            'actions' => $actions,
        ]);
    }
}
