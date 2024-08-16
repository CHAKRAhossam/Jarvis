<?php

namespace App\Controller;

use App\Entity\Site;
use App\Form\SiteType;
use App\Repository\SiteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\String\Slugger\SluggerInterface;
use App\Form\CriteriaFormType;
use App\Service\FileUploader;

#[Route('/sites')]
class SiteController extends AbstractController
{
    #[Route('/', name: 'site_index', methods: ['GET'])]
    public function index(Request $request, SiteRepository $siteRepository, PaginatorInterface $paginator): Response
    {
        $columnsForComponent = $siteRepository->getColumnsForComponent();

        // Creating the form
        $form = $this->createForm(CriteriaFormType::class, null, [
            'method' => 'GET',
            'action' => $this->generateUrl('site_index'),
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

        $sites = $siteRepository->getFiltredSites($criteria);
        $query = $sites->getQuery();

        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1), // Current page number, defaults to 1
            10 // Number of items per page
        );
        return $this->render('site/index.html.twig', [
            'pagination' => $pagination,
            'columns' => $columnsForComponent,
            'form' => $form->createView(),
        ]);
    }

    

    #[Route('/new', name: 'site_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager,SluggerInterface $slugger): Response
    {
        $site = new Site();
        $fileUploader= new FileUploader("uploads/images/",$slugger);
        $form = $this->createForm(SiteType::class, $site);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $site->setCreatedAt(new \DateTimeImmutable());
            /** @var UploadedFile $file */
            $file = $form->get('image')->getData();
            if ($file) {
                $newFilename = $fileUploader->upload($file);
                $site->setImageFilename($newFilename);
            }
            $entityManager->persist($site);
            $entityManager->flush();
            $this->addFlash('success', 'Site has been created successfully.');


            return $this->redirectToRoute('site_index');
        }

        return $this->render('site/form.html.twig', [
            'site' => $site,
            'form' => $form->createView(),
            'is_edit' => false,
        ]);
    }

    #[Route('/{id}', name: 'site_show', methods: ['GET'])]
    public function show(Site $site): Response
    {
        return $this->render('site/show.html.twig', [
            'site' => $site,
        ]);
    }

    #[Route('/{id}/edit', name: 'site_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Site $site, EntityManagerInterface $entityManager,SluggerInterface $slugger): Response
    {
        $fileUploader= new FileUploader("uploads/images/",$slugger);
        $form = $this->createForm(SiteType::class, $site);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $file */
            $file = $form->get('image')->getData();
            if ($file) {
                $newFilename = $fileUploader->upload($file);
                $site->setImageFilename($newFilename);
            }
            $entityManager->flush();
            $this->addFlash('success', 'Site has been updated successfully.');


            return $this->redirectToRoute('site_index');
        }

        return $this->render('site/form.html.twig', [
            'site' => $site,
            'form' => $form->createView(),
            'is_edit' => true,
        ]);
    }

    #[Route('/{id}/delete', name: 'site_delete', methods: ['POST'])]
    public function delete(Request $request, Site $site, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$site->getId(), $request->request->get('_token'))) {
            $now = new \DateTime();
            $site->setDeletedAt($now);

            $entityManager->flush();
            $this->addFlash('warning', 'Site has been deleted successfully.');

        }

        return $this->redirectToRoute('site_index');
    }

    #[Route('/{id}/restore', name: 'site_restore', methods: ['POST'])]
    public function restore(Request $request, Site $site, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('restore'.$site->getId(), $request->request->get('_token'))) {
            $site->setDeletedAt(null);

            $entityManager->flush();
            $this->addFlash('success', 'Site has been restored successfully.');

        }

        return $this->redirectToRoute('site_index');
    }

    
        
    #[Route("/site/{id}/commands", name:"site_commands")]
    public function showCommands(Site $site): Response
    {
        // Get the commands associated with the site
        $commands = $site->getCommands();

        // Render the template with the commands
        return $this->render('site/commands.html.twig', [
            'site' => $site,
            'commands' => $commands,
        ]);
    }

}
