<?php

// src/Controller/HomeController.php

namespace App\Controller;

use App\Repository\CommandRepository;
use App\Repository\SiteRepository;
use App\Repository\UserRepository;
use App\Repository\ServerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function dashboard(
        CommandRepository $commandRepository,
        UserRepository $userRepository,
        ServerRepository $serverRepository,
        SiteRepository $siteRepository
    ): Response {

        $doneCount = $commandRepository->count(['status' => 'done']);
        $inProgressCount = $commandRepository->count(['status' => 'inprogress']);
        $rejectedCount = $commandRepository->count(['status' => 'rejected']);

        $userCount = $userRepository->countUsers();

        $serverCount = $serverRepository->countServers();
        $siteCount = $siteRepository->countSites();
        $siteCommandCounts = $siteRepository->findSitesWithCommandCounts();


        $adminUsers = $userRepository->findUsersWithAdminRole();
        $adminCount = count($adminUsers);


        // Process data for the chart

        return $this->render('home/index.html.twig', [
            'doneCount' => $doneCount,
            'inProgressCount' => $inProgressCount,
            'rejectedCount' => $rejectedCount,
            'userCount' => $userCount,
            'adminCount' => $adminCount,
            'serverCount'=>$serverCount,
            'siteCount'=>$siteCount,
            'siteCommandCounts' => $siteCommandCounts,

       
        ]);
    }


}
