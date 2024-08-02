<?php
namespace App\Controller;

use App\Repository\{CommandRepository,SiteRepository, UserRepository, ServerRepository };
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/home', name: 'home')]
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

        [$userCount,$serverCount, $siteCount,
         $siteCommandCounts, $adminUsers ] = [$userRepository->countUsers(), 
            $serverRepository->countServers(), $siteRepository->countSites(), 
            $siteRepository->findSitesWithCommandCounts(), 
            $userRepository->findUsersWithAdminRole()];
            $adminCount = count($adminUsers);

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
