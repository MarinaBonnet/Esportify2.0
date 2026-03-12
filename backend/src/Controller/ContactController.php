<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'contact')]
    public function index(Request $request, MailerInterface $mailer): Response
    {
        $success = false;

        if ($request->isMethod('POST')) {

            $name = $request->request->get('name');
            $emailUser = $request->request->get('email');
            $messageUser = $request->request->get('message');

            // Envoi du mail via Mailhog
            $email = (new Email())
                ->from('no-reply@esportify.fr')
                ->to('admin@esportify.fr')
                ->subject('Nouveau message depuis Esportify')
                ->text("
Nom : $name
Email : $emailUser

Message :
$messageUser
                ");

            $mailer->send($email);

            $success = true;
        }

        return $this->render('contact/contact.html.twig', [
            'success' => $success
        ]);
    }
}
