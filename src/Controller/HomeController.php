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
        //previson off activity 
        // Get today's date and the date 10 days from now
        $today = new \DateTimeImmutable();
        $tenDaysAhead = $today->modify('+10 days');

        // Fetch commands between today and ten days ahead
        $commands = $commandRepository->findCommandsByDateRange($today, $tenDaysAhead);

        // Prepare data for the chart
        $dailyCommandCounts = [];
        $period = new \DatePeriod($today, new \DateInterval('P1D'), $tenDaysAhead->modify('+1 day'));

        foreach ($period as $date) {
            $dateString = $date->format('Y-m-d');
            $dailyCommandCounts[$dateString] = 0; // Initialize with zero
        }

        foreach ($commands as $command) {
            $dateString = $command['planningDate']->format('Y-m-d');
            $dailyCommandCounts[$dateString]++;
        }
        //
        $user = $this->getUser();
        $roles = $user->getRoles();

        // Prioritize ROLE_ADMIN
    $isAdminRole = in_array('ROLE_ADMIN', $roles);

    // If the user is not an admin, check for ROLE_USER
    $isUserRole = !$isAdminRole && in_array('ROLE_USER', $roles);

    // Count the commands based on the roles
    $doneCount = $commandRepository->countByStatus('done', $isUserRole ? $user : null);
    $inProgressCount = $commandRepository->countByStatus('inprogress', $isUserRole ? $user : null);
    $rejectedCount = $commandRepository->countByStatus('rejected', $isUserRole ? $user : null);


        $userCount = $userRepository->countUsers();
        $user = $this->getUser();

        [
            $userCount,
            $serverCount, 
            $siteCount,
            $siteCommandCounts, 
            $serverSiteCounts,
            $adminUsers 
         ]
          =
          [
            $userRepository->countUsers(), 
            $serverRepository->countServers(),
            $siteRepository->countSites(), 
            $siteRepository->findSitesWithCommandCounts($user), 
            $serverRepository->findServersWithSiteCounts(),
            $userRepository->findUsersWithAdminRole()
        ];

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
            'serverSiteCounts' => $serverSiteCounts,
            'dailyCommandCounts' => $dailyCommandCounts,

       
        ]);
    }


}
