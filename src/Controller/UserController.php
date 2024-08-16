<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Knp\Component\Pager\PaginatorInterface;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use App\Form\CriteriaFormType;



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
        $columnsForComponent = $userRepository->getColumnsForComponent();
    
        // Creating the form
        $form = $this->createForm(CriteriaFormType::class, null, [
            'method' => 'GET',
            'action' => $this->generateUrl('user_index'),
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
    
        $users = $userRepository->getFiltredUsers($criteria);
        $query = $users->getQuery();
    
        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1), // Current page number, defaults to 1
            5 // Number of items per page
        );
    
        return $this->render('user/index.html.twig', [
            'pagination' => $pagination,
            'columns' => $columnsForComponent,
            'form' => $form->createView(),
        ]);
    }
    


    #[Route('/new', name: 'user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setCreatedAt(new \DateTimeImmutable());
            try {
                // Set the default password
                $hashedPassword = $this->passwordHasher->hashPassword($user, 'tomodify');
                $user->setPassword($hashedPassword);
    
                $entityManager->persist($user);
                $entityManager->flush();
                $this->addFlash('success', 'User has been created successfully.');

    
                return $this->redirectToRoute('user_index', [], Response::HTTP_SEE_OTHER);
            } catch (UniqueConstraintViolationException $e) {
                $this->addFlash('danger', 'Email already exists. Please choose a different email.');
            }
        }
    
        return $this->render('user/new.html.twig', [
            'user' => $user,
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
    public function edit(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'User has been updated successfully.');


            return $this->redirectToRoute('user_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('user/edit.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$user->getId(), $request->request->get('_token'))) {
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
        if ($this->isCsrfTokenValid('restore'.$user->getId(), $request->request->get('_token'))) {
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
