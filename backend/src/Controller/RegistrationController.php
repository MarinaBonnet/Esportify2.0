<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Repository\UserRepository;
use App\Security\EmailVerifier;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;

class RegistrationController extends AbstractController
{
    public function __construct(private EmailVerifier $emailVerifier)
    {
    }

    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $userPasswordHasher,
        Security $security,
        EntityManagerInterface $entityManager,
        AuditLogger $auditLogger
    ): Response {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $plainPassword = $form->get('plainPassword')->getData();
            $user->setPassword(
                $userPasswordHasher->hashPassword($user, $plainPassword)
            );

            $user->setUpdatedAt(new \DateTime());

            $entityManager->persist($user);
            $entityManager->flush();

            // 🔥 AUDIT LOG
            $auditLogger->log(
                $user,
                'user_registered',
                ['email' => $user->getEmail()]
            );

            $this->emailVerifier->sendEmailConfirmation(
                'app_verify_email',
                $user,
                (new TemplatedEmail())
                    ->from(new Address('marinabpro302@gmail.com', 'Esportify'))
                    ->to($user->getEmail())
                    ->subject('Please Confirm your Email')
                    ->htmlTemplate('registration/confirmation_email.html.twig')
            );

            $this->addFlash('success', 'Inscription réussie ! Vérifie tes emails.');

            return $this->redirectToRoute('app_plateform');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }

    #[Route('/verify/email', name: 'app_verify_email')]
    public function verifyUserEmail(
        Request $request,
        TranslatorInterface $translator,
        UserRepository $userRepository,
        AuditLogger $auditLogger
    ): Response {
        $redirectRoute = 'app_login';

        $id = $request->query->get('id');

        if ($id) {
            $user = $userRepository->find($id);

            if ($user) {
                try {
                    $this->emailVerifier->handleEmailConfirmation($request, $user);

                    // 🔥 AUDIT LOG
                    $auditLogger->log(
                        $user,
                        'email_verified',
                        [
                            'userId' => $user->getId(),
                            'email' => $user->getEmail()
                        ]
                    );

                    $this->addFlash('success', 'Email vérifié avec succès !');
                } catch (VerifyEmailExceptionInterface $exception) {
                    $this->addFlash(
                        'verify_email_error',
                        $translator->trans($exception->getReason(), [], 'VerifyEmailBundle')
                    );
                }
            } else {
                $this->addFlash('verify_email_error', 'Utilisateur introuvable.');
            }
        } else {
            $this->addFlash('verify_email_error', 'Lien invalide.');
        }

        return $this->redirectToRoute($redirectRoute);
    }

    #[Route('/verify/resend', name: 'app_verify_resend')]
    public function resendVerificationEmail(Security $security, AuditLogger $auditLogger): Response
    {
        /** @var User $user */
        $user = $security->getUser();

        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        if ($user->isVerified()) {
            $this->addFlash('info', 'Votre email est déjà vérifié.');
            return $this->redirectToRoute('app_login');
        }

        $this->emailVerifier->sendEmailConfirmation(
            'app_verify_email',
            $user,
            (new TemplatedEmail())
                ->from(new Address('marinabpro302@gmail.com', 'Esportify'))
                ->to($user->getEmail())
                ->subject('Renvoyer la vérification de votre email')
                ->htmlTemplate('registration/confirmation_email.html.twig')
        );

        // 🔥 AUDIT LOG
        $auditLogger->log(
            $user,
            'verification_email_resent',
            [
                'userId' => $user->getId(),
                'email' => $user->getEmail()
            ]
        );

        $this->addFlash('success', 'Un nouvel email de vérification a été envoyé.');

        return $this->redirectToRoute('app_login');
    }
}
