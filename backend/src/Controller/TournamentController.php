<?php

namespace App\Controller;

use App\Entity\Tournament;
use App\Form\MediaType;
use App\Service\AuditLogger;
use App\Service\MediaUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class TournamentController extends AbstractController
{
    #[Route('/tournament/{id}/banner', name: 'tournament_banner')]
    public function uploadBanner(
        Tournament $tournament,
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
                $media = $mediaUploader->upload($file,'banners','banner');
                $tournament->setBanner($media);

                $em->persist($media);
                $em->flush();
                
                $auditLogger->log(
                    $this->getUser(),
                    'tournament_updated',
                    [
                        'tournamentId' => $tournament->getId(),
                        'name' => $tournament->getName()
                    ]
                );
            }

            return $this->redirectToRoute('tournament_banner', ['id' => $tournament->getId()]);
        }

        return $this->render('tournament/banner.html.twig', [
            'form' => $form->createView(),
            'tournament' => $tournament,
        ]);
    }

    #[Route('/tournament/{id}/json', name: 'tournament_json')]
    public function tournamentJson(Tournament $tournament): JsonResponse
    {
        //Tableau pour stocker les pseudos
        $playerList = [];

        foreach ($tournament->getRegistrations() as $registrations){
            $playerList[] = $registrations->getUser()->getPseudo();
        }
        return new JsonResponse([
            'name' => $tournament->getName(),
            'description' => $tournament->getDescription(),
            'start' => $tournament->getStartDate()->format('d-m-Y H:i'),
            'end' => $tournament->getEndDate()->format('d-m-Y H:i'),
            'organizer' => $tournament->getOrganizer()->getPseudo(),
            'players' => $tournament->getPlayers()->count(),
            'status' => $tournament->getStatus(),
        ]);
    }

}
