<?php

namespace App\Controller;

use App\Entity\Crontab;
use App\Form\CronType;
use App\Service\CrontabService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Knp\Component\Pager\PaginatorInterface;
use App\Repository\CrontabRepository;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\CriteriaFormType;
use App\Service\ActionService;

#[Route('/crontab')]
class CrontabController extends AbstractController
{
    private CrontabService $crontabService;
    private EntityManagerInterface $entityManager;
    private ActionService $actionService;

    public function __construct(CrontabService $crontabService, EntityManagerInterface $entityManager, ActionService $actionService)
    {
        $this->crontabService = $crontabService;
        $this->entityManager = $entityManager;
        $this->actionService = $actionService;

    }

    #[Route('/', name: 'crontab_index', methods: ['GET'])]
    public function index(Request $request, CrontabRepository $crontabRepository, PaginatorInterface $paginator): Response
    {
        // $this->crontabService->clearAndRepopulateCronFiles();

        $columnsForComponent = $crontabRepository->getColumnsForComponent();

        // Creating the form
        $form = $this->createForm(CriteriaFormType::class, null, [
            'method' => 'GET',
            'action' => $this->generateUrl('crontab_index'),
            'columns' => $columnsForComponent, 

        ]);

          // Handle form submission
          $form->handleRequest($request);
          $criteria = [];
  
          if ($form->isSubmitted() && $form->isValid()) {
              $criteria = $form->getData()['criteria'];
          } else {
              // Manually parse query parameters if the form is not submitted
              $queryParams = $request->query->all();
  
              // Adjust your keys based on how your form fields are named
              $criteriaParams = $queryParams['criteria_form']['criteria'] ?? [];
              foreach ($criteriaParams as $param) {
                  if (isset($param['column'], $param['condition'], $param['value'])) {
                      $criteria[] = [
                          'column' => $param['column'],
                          'condition' => $param['condition'],
                          'value' => $param['value'],
                      ];
                  }
              }
          }
          $user = $this->getUser();

         if ($this->isGranted('ROLE_ADMIN')) {
             // Admins can see all commands
             
         } else {
             // Non-admins can only see their own commands
             $criteria[] = [
                 'column' => 'owner',
                 'condition' => 'is',
                 'value' => $user,
             ];
             
         }
        $crons = $crontabRepository->getFiltredCrontabs($criteria);
        $query = $crons->getQuery();

        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1), // Current page number, defaults to 1
            5 // Number of items per page
        );
        return $this->render('crontabs/index.html.twig', [
            'pagination' => $pagination,
            'columns' => $columnsForComponent,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/new', name: 'crontab_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $crontab = new Crontab();
        $form = $this->createForm(CronType::class, $crontab, [
            'is_edit' => false, 
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $server = $crontab->getSite()->getServer();
            $crontab->setServer($server);

            $user = $this->getUser();
            $crontab->setOwner($user);
            $crontab->setStatus("inprogress");
            $crontab->setCreatedAt(new \DateTimeImmutable());
            // Ensure defaultUser is set to 'www-Data' if null
            if ($crontab->getDefaultUser() === null) {
                $crontab->setDefaultUser('www-data');
            }
    
            $this->entityManager->persist($crontab);
            $this->entityManager->flush();

              // Use the ActionService to create the Action entity
           $action = $this->actionService->createAction(
            $user,
            'Create crontab',
            'Crontab',
            $crontab->getId() // ID of the entity related to this action
        );

            $this->crontabService->clearAndRepopulateCronFiles();
            return $this->redirectToRoute('crontab_index');
        }

        return $this->render('crontabs/new.html.twig', [
            'form' => $form->createView(),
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
    public function edit(Request $request, Crontab $crontab): Response
    {
        $form = $this->createForm(CronType::class, $crontab, [
            'is_edit' => true,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {   
            $server = $crontab->getSite()->getServer();
            $crontab->setServer($server);
            $this->entityManager->flush();
            $this->crontabService->clearAndRepopulateCronFiles();
            $user=$crontab->getOwner();
              // Use the ActionService to create the Action entity
           $action = $this->actionService->createAction(
            $user,
            'Edit crontab',
            'Crontab', // e.g., 'User'
            $crontab->getId() // ID of the entity related to this action
        );

            return $this->redirectToRoute('crontab_index');
        }

        return $this->render('crontabs/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/delete', name: 'crontab_delete', methods: ['POST'])]
    public function delete(Request $request, Crontab $crontab): Response
    {
        if ($this->isCsrfTokenValid('delete' . $crontab->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($crontab);
            $this->entityManager->flush();

            $this->crontabService->clearAndRepopulateCronFiles();
        }

        return $this->redirectToRoute('crontab_index');
    }
}
