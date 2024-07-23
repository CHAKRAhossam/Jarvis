<?php

namespace App\Controller;

use App\Form\ResetPasswordType;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\TokenGenerator\TokenGeneratorInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Twig\Environment;


class ResetPasswordController extends AbstractController
{
    private $twig;
    public function __construct(Environment $twig)
    {
        $this->twig = $twig;
    }
    #[Route('/forgot-password', name: 'app_forgot_password_request')]
    public function request(Request $request, UserRepository $userRepository, TokenGeneratorInterface $tokenGenerator, MailerInterface $mailer, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');

            /** @var User $user */
            $user = $userRepository->findOneBy(['email' => $email]);

            if (!$user) {
                $this->addFlash('error', 'Email address not found.');
                return $this->redirectToRoute('app_forgot_password_request');
            }

            $token = $tokenGenerator->generateToken();

            $user->setResetToken($token);
            $em->persist($user);
            $em->flush();

            $url = $this->generateUrl('app_reset_password', ['token' => $token], UrlGeneratorInterface::ABSOLUTE_URL);

            $emailMessage = (new TemplatedEmail())
                ->from($_ENV['MAILER_FROM_ADDRESS'])  
                ->to($user->getEmail())
                ->subject('Your password reset request')
                ->htmlTemplate('reset_password/mail.html.twig')
                ->textTemplate('reset_password/mail.txt.twig')
                ->context(['url' => $url]);

            $mailer->send($emailMessage);

            $this->addFlash('success', 'Password reset email sent.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('reset_password/index.html.twig');
    }

    #[Route('/reset-password/{token}', name: 'app_reset_password')]
    public function reset(Request $request, string $token, UserRepository $userRepository, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $userRepository->findOneBy(['resetToken' => $token]);

        if (!$user) {
            $this->addFlash('error', 'Invalid token.');
            return $this->redirectToRoute('app_login');
        }

        $form = $this->createForm(ResetPasswordType::class);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $password = $data['password'];

            $user->setPassword($passwordHasher->hashPassword($user, $password));
            $user->setResetToken(null);
            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Password has been reset.');
            return $this->redirectToRoute('app_login');
        }

        // Check for form errors
        if ($form->isSubmitted() && !$form->isValid()) {
            $formErrors = $form->getErrors(true);

            foreach ($formErrors as $error) {
                if ($error->getMessage() === 'The password fields must match.') {
                    $this->addFlash('error', 'Passwords do not match.');
                }
            }
        }

        return $this->render('reset_password/reset.html.twig', [
            'form' => $form->createView(),
            'token' => $token,
        ]);
    }
}
