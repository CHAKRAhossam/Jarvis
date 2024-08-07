<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/help')]
class HelpController extends AbstractController
{
    #[Route('/', name: 'app_help')]
    public function index(): Response
    {
        return $this->render('help/index.html.twig', [
            'controller_name' => 'HelpController',
        ]);
    }

    #[Route('/Commands', name: 'cmd_help')]
    public function commandHelp(): Response
    {
        return $this->render('help/CmdHelp.html.twig', [
            'controller_name' => 'HelpController',
        ]);
    }
}
