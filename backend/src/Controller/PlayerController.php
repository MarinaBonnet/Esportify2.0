<?php

namespace App\Controller;

use App\Entity\Player;
use App\Form\MediaType;
use App\Service\AuditLogger;
use App\Service\MediaUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PlayerController extends AbstractController
{
    #[Route('/player/{id}/avatar', name: 'player_avatar')]
    public function uploadAvatar(
        Player $player,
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
                // Upload du fichier
                $media = $mediaUploader->upload($file,'avatars','avatar');
                

                // Associer au player
                $player->setAvatar($media);

                // Sauvegarder
                $em->persist($media);
                $em->flush();
                $auditLogger->log(
                    $this->getUser(),
                    'player_updated',
                    [
                        'playerId' => $player->getId(),
                        'fields' => ['avatar', 'pseudo', 'bio']
                    ]
                );

            }

            return $this->redirectToRoute('player_avatar', ['id' => $player->getId()]);
        }

        return $this->render('player/avatar.html.twig', [
            'form' => $form->createView(),
            'player' => $player,
        ]);
    }
}
