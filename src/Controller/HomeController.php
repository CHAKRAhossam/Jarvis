<?php

namespace App\Controller;

use App\Repository\{CommandRepository, SiteRepository, UserRepository, ServerRepository,CrontabRepository};
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use TCPDF;

class HomeController extends AbstractController
{
    #[Route('/home', name: 'home')]
    public function dashboard(
        CommandRepository $commandRepository,
        UserRepository $userRepository,
        ServerRepository $serverRepository,
        SiteRepository $siteRepository
    ): Response {
        // Your existing dashboard logic here...

        // Collect necessary data for PDF
        $user = $this->getUser();
        $roles = $user->getRoles();
        $isAdminRole = in_array('ROLE_ADMIN', $roles);
        $isUserRole = !$isAdminRole && in_array('ROLE_USER', $roles);

        $doneCount = $commandRepository->countByStatus('done', $isUserRole ? $user : null);
        $inProgressCount = $commandRepository->countByStatus('inprogress', $isUserRole ? $user : null);
        $rejectedCount = $commandRepository->countByStatus('rejected', $isUserRole ? $user : null);

        $userCount = $userRepository->countUsers();
        $serverCount = $serverRepository->countServers();
        $siteCount = $siteRepository->countSites();
        $siteCommandCounts = $siteRepository->findSitesWithCommandCounts($user);
        $serverSiteCounts = $serverRepository->findServersWithSiteCounts();
        $adminUsers = $userRepository->findUsersWithAdminRole();
        $adminCount = count($adminUsers);

        $today = new \DateTimeImmutable();
        $tenDaysAhead = $today->modify('+10 days');
        $commands = $commandRepository->findCommandsByDateRange($today, $tenDaysAhead,'planningDate');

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

        return $this->render('home/index.html.twig', [
            'doneCount' => $doneCount,
            'inProgressCount' => $inProgressCount,
            'rejectedCount' => $rejectedCount,
            'userCount' => $userCount,
            'adminCount' => $adminCount,
            'serverCount' => $serverCount,
            'siteCount' => $siteCount,
            'siteCommandCounts' => $siteCommandCounts,
            'serverSiteCounts' => $serverSiteCounts,
            'dailyCommandCounts' => $dailyCommandCounts,
        ]);
    }

    #[Route('/telecharger-pdf', name: 'telecharger_pdf')]
    public function telechargerResumeActivite(
        CommandRepository $commandRepository,
        UserRepository $userRepository,
        ServerRepository $serverRepository,
        SiteRepository $siteRepository,
        CrontabRepository $crontabRepository
    ): Response {
        // Collect the data needed for the PDF
        $user = $this->getUser();
        $roles = $user->getRoles();
        $isAdminRole = in_array('ROLE_ADMIN', $roles);
        $isUserRole = !$isAdminRole && in_array('ROLE_USER', $roles);

        $today = new \DateTimeImmutable();
        $firstDayOfMonth = $today->modify('first day of this month');
        $lastDayOfLastMonth = $firstDayOfMonth->modify('-1 day');
        $firstDayOfLastMonth = $lastDayOfLastMonth->modify('first day of this month');
        $lastDayOfLastMonth = $firstDayOfLastMonth->modify('last day of this month');


        $addedSite_thismounth= $siteRepository->findSitesByDateRange($firstDayOfLastMonth, $lastDayOfLastMonth,'createdAt');
        $deletedSite_thismounth=$siteRepository->findSitesByDateRange($firstDayOfLastMonth, $lastDayOfLastMonth,'deleted_at');
        $addedserver_thismounth=$serverRepository->findServerByDateRange($firstDayOfLastMonth, $lastDayOfLastMonth,'createdAt');
        $deletedserver_thismounth=$serverRepository->findServerByDateRange($firstDayOfLastMonth, $lastDayOfLastMonth,'deleted_at');
        $addedCrontab_thismounth=$crontabRepository->findCrontabByDateRange($firstDayOfLastMonth, $lastDayOfLastMonth,'createdAt');
        $commandeExecuted_thismounth=[];//will be added after PR [clear and regulate cronfiles] merged
            
        //var_dump($addedSite_thismounth);
        
        // Create a new PDF document
        $pdf = new TCPDF();

        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Votre Nom');
        $pdf->SetTitle('Résumé de l\'Activité du Site');
        $pdf->SetSubject('Activité du Dernier Mois');

        // Add a page
        $pdf->AddPage();
        
        // Set content
        $html = $this->renderView('home/pdf.html.twig', [
            'addedSite_thismounth' => $addedSite_thismounth,
            'deletedSite_thismounth' => $deletedSite_thismounth,
            'addedServer_thismounth' => $addedserver_thismounth,
            'deletedServer_thismounth' => $deletedserver_thismounth,
            'addedCrontab_thismounth' => $addedCrontab_thismounth,
            'commandeExecuted_thismounth' => $commandeExecuted_thismounth,
            
        ]);


        // Write the HTML content to the PDF
        $pdf->writeHTML($html, true, false, true, false, '');

        // Output the PDF as a download
        return new Response($pdf->Output('resume_activite_site.pdf', 'I'), 200, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
