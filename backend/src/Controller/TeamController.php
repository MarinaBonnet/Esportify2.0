<?php

namespace App\Controller;

use App\Entity\Team;
use App\Form\MediaType;
use App\Service\AuditLogger;
use App\Service\MediaUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TeamController extends AbstractController
{
    #[Route('/team/{id}/logo', name: 'team_logo')]
    public function uploadLogo(
        Team $team,
        Request $request,
        MediaUploader $mediaUploader,
        EntityManagerInterface $em,
        AuditLogger $auditLogger
    ): Response {
        $form = $this->createForm(MediaType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('file')->getData();

            if ($file) {
                $media = $mediaUploader->upload($file, 'logos', 'logo');
                $team->setLogo($media);

                $em->persist($media);
                $em->flush();

                // 🔥 AUDIT LOG —
                $auditLogger->log(
                    $this->getUser(),
                    'team_updated',
                    [
                        'teamId' => $team->getId(),
                        'name' => $team->getName(),
                        'logo' => $media->getFilename()
                    ]
                );
            }

            return $this->redirectToRoute('team_logo', ['id' => $team->getId()]);
        }

        return $this->render('team/logo.html.twig', [
            'form' => $form->createView(),
            'team' => $team,
        ]);
    }
}
