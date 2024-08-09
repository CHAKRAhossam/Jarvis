<?php

namespace App\Controller;
use App\Entity\User;


use App\Form\EditProfilType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Service\FileUploader;
use Symfony\Component\String\Slugger\SluggerInterface;


class SecurityController extends AbstractController
{

    private $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Check if the user is already logged in
        if ($this->isGranted('IS_AUTHENTICATED_FULLY')) {
            return $this->redirectToRoute('home');
        }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route('/profil', name: 'profil', methods: ['GET'])]
    public function loggedUser(Security $security): Response
    {
        return $this->render('user/profil.html.twig', [
            'user' => $security->getUser(),
        ]);
    }

    #[Route('/{id}/profil/edit', name: 'user_editprofil', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher, SluggerInterface $slugger): Response
    {
        $authenticatedUser = $this->getUser();
    
        // Ensure the authenticated user can only edit their own profile
        if ($authenticatedUser->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException('You do not have access to edit this profile.');
        }
    
        $fileUploader = new FileUploader("uploads/images/", $slugger);
        $form = $this->createForm(EditProfilType::class, $user);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $file */
            $file = $form->get('image')->getData();
            if ($file) {
                $newFilename = $fileUploader->upload($file);
                $user->setImageFilename($newFilename);
            }
    
            $plainPassword = $form->get('password')->getData();
            if (!empty($plainPassword)) {
                $encodedPassword = $passwordHasher->hashPassword($user, $plainPassword);
                $user->setPassword($encodedPassword);
    
                // Add a flash message for successful password change
                $this->addFlash('success', 'Password changed successfully.');
            }
    
            $entityManager->flush();
            // Add a flash message for successful profile update
            $this->addFlash('success', 'Profile updated successfully.');
    
            return $this->redirectToRoute('user_editprofil', ['id' => $user->getId()], Response::HTTP_SEE_OTHER);
        }
    
        return $this->render('security/editProfile.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }
    

   
}



