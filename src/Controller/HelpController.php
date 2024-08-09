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
        return $this->render('help/index.html.twig');
    }

    #[Route('/Entities', name: 'et_help')]
    public function entityHelp(): Response
    {
        return $this->render('help/CmdHelp.html.twig');
    }
    
    #[Route('/profil', name: 'pr_help')]
    public function profilHelp(): Response
    {
        return $this->render('help/profilHelp.html.twig');
    }
}
