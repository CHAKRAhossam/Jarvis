<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Knp\Component\Pager\PaginatorInterface;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use App\Form\CriteriaFormType;
use App\Form\EditProfilType;
use App\Service\FileUploader;
use Symfony\Component\String\Slugger\SluggerInterface;



#[Route('/user')]
class UserController extends AbstractController
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }


  

    #[Route('/', name: 'user_index', methods: ['GET'])]
    public function index(Request $request, UserRepository $userRepository, PaginatorInterface $paginator): Response
    {
        // Creating the form
        $form = $this->createForm(CriteriaFormType::class, null, [
            'method' => 'GET',
            'action' => $this->generateUrl('user_index'),
        ]);

        // Retrieve all the query parameters
        $queryParams = $request->query->all();
        $columnsParam = $queryParams['column'] ?? [];
        $conditionsParam = $queryParams['condition'] ?? [];
        $valuesParam = $queryParams['value'] ?? [];

        $criteria = [];
        foreach ($columnsParam as $index => $column) {
            if (isset($conditionsParam[$index]) && isset($valuesParam[$index])) {
                $criteria[] = [
                    'column' => $column,
                    'condition' => $conditionsParam[$index],
                    'value' => $valuesParam[$index],
                ];
            }
        }

        $users = $userRepository->getFiltredUsers($criteria);
        $query = $users->getQuery();

        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1), // Current page number, defaults to 1
            5 // Number of items per page
        );

        $columnsForComponent = $userRepository->getColumnsForComponent();

        return $this->render('user/index.html.twig', [
            'pagination' => $pagination,
            'columns' => $columnsForComponent,
            'form' => $form->createView(),
        ]);
    }


    #[Route('/new', name: 'user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager,SluggerInterface $slugger): Response
    {
        $user = new User();
        $fileUploader= new FileUploader("uploads/images/",$slugger);
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // Set the default password
                $hashedPassword = $this->passwordHasher->hashPassword($user, 'tomodify');
                $user->setPassword($hashedPassword);
                
                /** @var UploadedFile $file */
                $file = $form->get('image')->getData();
                if ($file) {
                    $newFilename = $fileUploader->upload($file);
                    $user->setImageFilename($newFilename);
                }

                // Set roles to the user
                $roles = $form->get('roles')->getData();
                $user->setRoles($roles);

                // Persist the user entity
                $entityManager->persist($user);
                $entityManager->flush();
                $this->addFlash('success', 'User has been created successfully.');

    
                return $this->redirectToRoute('user_index', [], Response::HTTP_SEE_OTHER);
            } catch (UniqueConstraintViolationException $e) {
                $this->addFlash('danger', 'Email already exists. Please choose a different email.');
            }
        }
    
        return $this->render('user/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    

    #[Route('/{id}', name: 'user_show', methods: ['GET'])]
    public function show(User $user): Response
    {
        return $this->render('user/show.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/{id}/edit', name: 'user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, EntityManagerInterface $entityManager,SluggerInterface $slugger): Response
    {
        $fileUploader= new FileUploader("uploads/images/",$slugger);
        $form = $this->createForm(EditProfilType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $file */
            $file = $form->get('image')->getData();
            if ($file) {
                $newFilename = $fileUploader->upload($file);
                $user->setImageFilename($newFilename);
            }
            $entityManager->flush();
            $this->addFlash('success', 'User has been updated successfully.');


            return $this->redirectToRoute('user_index', [], Response::HTTP_SEE_OTHER);
        }

        //dd($form->getErrors()->count());

        return $this->render('user/edit.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/delete', name: 'user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $user->getId(), $request->request->get('_token'))) {
            $now = new \DateTime();
            $user->setDeletedAt($now);

            $entityManager->flush();
            $this->addFlash('warning', 'User has been deleted successfully.');

        }

        return $this->redirectToRoute('user_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/restore', name: 'user_restore', methods: ['POST'])]
    public function restore(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('restore' . $user->getId(), $request->request->get('_token'))) {
            $user->setDeletedAt(null);

            $entityManager->flush();
            $this->addFlash('success', 'User has been restored successfully.');

        }

        return $this->redirectToRoute('user_index');
    }

    #[Route('/user/commands', name: 'user_commands', methods: ['GET'])]
    public function showUserCommands(): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('You must be logged in to view this page.');
        }

        $commands = $user->getCommands();

        return $this->render('user/commandsHistory.html.twig', [
            'user' => $user,
            'commands' => $commands,
        ]);
    }

}
