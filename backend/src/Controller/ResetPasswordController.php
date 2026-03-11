<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ChangePasswordFormType;
use App\Form\ResetPasswordRequestFormType;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\ResetPassword\Controller\ResetPasswordControllerTrait;
use SymfonyCasts\Bundle\ResetPassword\Exception\ResetPasswordExceptionInterface;
use SymfonyCasts\Bundle\ResetPassword\ResetPasswordHelperInterface;

#[Route('/reset-password')]
class ResetPasswordController extends AbstractController
{
    use ResetPasswordControllerTrait;

    public function __construct(
        private ResetPasswordHelperInterface $resetPasswordHelper,
        private EntityManagerInterface $entityManager
    ) {}

    #[Route('', name: 'app_forgot_password_request')]
    public function request(
        Request $request,
        MailerInterface $mailer,
        TranslatorInterface $translator,
        AuditLogger $auditLogger
    ): Response {
        $form = $this->createForm(ResetPasswordRequestFormType::class);
        $form->handleRequest($request);
        $response = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $email = $form->get('email')->getData();

            // 🔥 AuditLog minimal
            $auditLogger->log(
                null,
                'password_reset_request_submitted',
                ['email' => $email]
            );

            $response = $this->processSendingPasswordResetEmail(
                $email,
                $mailer,
                $auditLogger
            );
        }

        return $response ?? $this->render('reset_password/request.html.twig', [
            'requestForm' => $form,
        ]);
    }

    #[Route('/check-email', name: 'app_check_email')]
    public function checkEmail(): Response
    {
        if (null === ($resetToken = $this->getTokenObjectFromSession())) {
            $resetToken = $this->resetPasswordHelper->generateFakeResetToken();
        }

        return $this->render('reset_password/check_email.html.twig', [
            'resetToken' => $resetToken,
        ]);
    }

    #[Route('/reset/{token}', name: 'app_reset_password')]
    public function reset(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        AuditLogger $auditLogger,
        ?string $token = null
    ): Response {
        $response = null;

        // 1) Si un token est présent dans l'URL → on le stocke en session
        if ($token) {
            $this->storeTokenInSession($token);
            $response = $this->redirectToRoute('app_reset_password');
        } else {
            // 2) Sinon on récupère le token depuis la session
            $token = $this->getTokenFromSession();

            if (null === $token) {
                throw $this->createNotFoundException('No reset password token found.');
            }

            try {
                /** @var User $user */
                $user = $this->resetPasswordHelper->validateTokenAndFetchUser($token);
            } catch (ResetPasswordExceptionInterface $e) {
                $this->addFlash('reset_password_error', 'Token invalide.');
                $response = $this->redirectToRoute('app_forgot_password_request');
            }

            // 3) Si pas encore de réponse → on traite le formulaire
            if (!$response) {
                $form = $this->createForm(ChangePasswordFormType::class);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {

                    $this->resetPasswordHelper->removeResetRequest($token);

                    $plainPassword = $form->get('plainPassword')->getData();
                    $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));
                    $this->entityManager->flush();

                    // 🔥 AuditLog
                    $auditLogger->log(
                        $user,
                        'password_reset',
                        [
                            'userId' => $user->getId(),
                            'email' => $user->getEmail()
                        ]
                    );

                    $this->cleanSessionAfterReset();

                    $response = $this->redirectToRoute('app_dashboard');
                } else {
                    $response = $this->render('reset_password/reset.html.twig', [
                        'resetForm' => $form,
                    ]);
                }
            }
        }

        return $response;
    }



    private function processSendingPasswordResetEmail(
        string $emailFormData,
        MailerInterface $mailer,
        AuditLogger $auditLogger
    ): RedirectResponse {
        $user = $this->entityManager->getRepository(User::class)->findOneBy([
            'email' => $emailFormData,
        ]);

        if (!$user) {
            return $this->redirectToRoute('app_check_email');
        }

        try {
            $resetToken = $this->resetPasswordHelper->generateResetToken($user);
        } catch (ResetPasswordExceptionInterface $e) {
            return $this->redirectToRoute('app_check_email');
        }

        $email = (new TemplatedEmail())
            ->from(new Address('marinabpro302@gmail.com', 'Esportify'))
            ->to($user->getEmail())
            ->subject('Your password reset request')
            ->htmlTemplate('reset_password/email.html.twig')
            ->context(['resetToken' => $resetToken]);

        $mailer->send($email);

        // 🔥 AuditLog : email envoyé
        $auditLogger->log(
            $user,
            'password_reset_email_sent',
            [
                'userId' => $user->getId(),
                'email' => $user->getEmail()
            ]
        );

        $this->setTokenObjectInSession($resetToken);

        return $this->redirectToRoute('app_check_email');
    }
}
