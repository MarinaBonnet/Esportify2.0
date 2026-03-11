<?php

namespace App\Controller;


use App\Entity\Media;
use App\Form\MediaType;
use App\Service\AuditLogger;
use App\Service\MediaUploader;
use App\Service\MediaRemover;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class MediaController extends AbstractController
{
    #[Route('/media/upload/{type}', name: 'media_upload')]
    public function upload(
        string $type,
        Request $request,
        MediaUploader $mediaUploader,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(MediaType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('file')->getData();

            if ($file) {
                // Dossier selon le type
                $folder = match ($type) {
                    'avatar' => 'avatars',
                    'logo' => 'logos',
                    'banner' => 'banners',
                    default => 'others'
                };

                // Upload
                $media = $mediaUploader->upload($file, $folder, $type);

                $em->persist($media);
                $em->flush();

                $this->addFlash('success', 'Fichier uploadé avec succès.');
            }

            return $this->redirectToRoute('media_upload', ['type' => $type]);
        }

        return $this->render('media/upload.html.twig', [
            'form' => $form->createView(),
            'type' => $type,
        ]);
    }

    #[Route('/media/{id}/delete', name: 'media_delete')]
    public function delete(
        Media $media,
        MediaRemover $mediaRemover,
        EntityManagerInterface $em,
        AuditLogger $auditLogger
    ): Response {
        // 1) Supprimer les fichiers
        $mediaRemover->remove($media);

        // 2) Détacher les entités liées
        if ($media->getPlayer()) {
            $media->getPlayer()->setAvatar(null);
        }

        if ($media->getTeam()) {
            $media->getTeam()->setLogo(null);
        }

        if ($media->getTournament()) {
            $media->getTournament()->setBanner(null);
        }

        // 3) Supprimer la ligne en base
        $em->remove($media);
        $em->flush();

        $this->addFlash('success', 'Media supprimé.');

        $auditLogger->log(
            $this->getUser(),
            'media_deleted',
            [
                'mediaId' => $media->getId(),
                'filename' => $media->getFilename()
            ]
        );

        return $this->redirectToRoute('home');
    }
}
