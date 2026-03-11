<?php

namespace App\Controller;

use App\Entity\Newsletter;
use App\Repository\NewsletterRepository;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Attribute\Route;

class NewsletterController extends AbstractController
{
    #[Route('/newsletter/subscribe', name: 'newsletter_subscribe_html', methods: ['POST'])]
    public function subscribeHtml(
        Request $request,
        NewsletterRepository $repo,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
        MailerInterface $mailer
    ): Response {
        $email = $request->request->get('email');

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->addFlash('error', 'Email invalide.');
            return $this->redirectToRoute('app_home');
        }

        $subscriber = $repo->findOneBy(['email' => $email]);

        if ($subscriber && $subscriber->isConfirmed()) {
            $this->addFlash('info', 'Tu es déjà inscrit(e) !');
            return $this->redirectToRoute('app_home');
        }

        if (!$subscriber) {
            $subscriber = new Newsletter();
            $subscriber->setEmail($email);
        }

        $token = bin2hex(random_bytes(32));
        $subscriber->setConfirmationToken($token);
        $subscriber->setIsConfirmed(false);

        $em->persist($subscriber);
        $em->flush();

        // Audit
        $auditLogger->log(null, 'newsletter_subscribe_requested', ['email' => $email]);

        // Email de confirmation
        $emailMessage = (new TemplatedEmail())
            ->from('no-reply@esportify.com')
            ->to($email)
            ->subject('Confirme ton inscription à la newsletter')
            ->htmlTemplate('newsletter/confirm_email.html.twig')
            ->context([
                'token' => $token,
                'email' =>$email
            ]);

        $mailer->send($emailMessage);

        $this->addFlash('success', 'Un email de confirmation t’a été envoyé !');

        return $this->redirectToRoute('app_home');
    }

    #[Route('/newsletter/confirm/{token}', name: 'newsletter_confirm')]
    public function confirm(
        string $token,
        NewsletterRepository $repo,
        EntityManagerInterface $em,
        AuditLogger $auditLogger
    ): Response {
        $subscriber = $repo->findOneBy(['confirmationToken' => $token]);

        if (!$subscriber) {
            return $this->render('newsletter/confirm-email.html.twig', [
                'error' => 'Lien invalide ou expiré.'
            ]);
        }

        $subscriber->setIsConfirmed(true);
        $subscriber->setConfirmationToken(null);
        $em->flush();

        $auditLogger->log(null, 'newsletter_confirmed', [
            'email' => $subscriber->getEmail()
        ]);

        return $this->render('newsletter/confirmed.html.twig', [
            'email' => $subscriber->getEmail(),
        ]);
    }

    #[Route('/newsletter/unsubscribe/{email}', name: 'newsletter_unsubscribe')]
    public function unsubscribe(
        string $email,
        NewsletterRepository $repo,
        EntityManagerInterface $em,
        AuditLogger $auditLogger
    ): Response {
        $subscriber = $repo->findOneBy(['email' => $email]);

        if (!$subscriber) {
            return $this->render('newsletter/unsubscribe-email.html.twig', [
                'error' => 'Email introuvable.'
            ]);
        }

        $subscriber->setUnsubscribedAt(new \DateTimeImmutable());
        $subscriber->setIsConfirmed(false);
        $em->flush();

        $auditLogger->log(null, 'newsletter_unsubscribed', [
            'email' => $email
        ]);

        return $this->render('newsletter/unsubscribe-email.html.twig', [
            'email' => $email,
        ]);
    }
}

