<?php

namespace App\Service;

use App\Entity\Media;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class MediaUploader
{
    public function __construct(
        private string $targetDirectory
    ) {}

    public function upload(UploadedFile $file, string $folder, string $type): Media
    {
        // Dossier final : /uploads/media/<folder>
        $uploadDir = $this->targetDirectory . '/' . $folder;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Nom du fichier original
        $originalName = uniqid() . '.' . $file->guessExtension();
        $originalPath = $uploadDir . '/' . $originalName;

        // Déplacement du fichier original
        $file->move($uploadDir, $originalName);

        // Nom du fichier WebP compressé
        $webpName = uniqid() . '.webp';
        $webpPath = $uploadDir . '/' . $webpName;

        // Compression WebP
        $this->compressToWebp($originalPath, $webpPath);

        // Supprimer l’original pour économiser de la place
        unlink($originalPath);

        // Miniature WebP
        $thumbnailPath = $uploadDir . '/thumb_' . $webpName;
        $this->createThumbnail($webpPath, $thumbnailPath, 300, 300);

        // Création de l'entité Media
        $media = new Media();
        $media->setFileName($webpName);
        $media->setOriginalName($file->getClientOriginalName());
        $media->setMimeType('image/webp');
        $media->setSize(filesize($webpPath));
        $media->setPath($webpPath);
        $media->setThumbnailPath($thumbnailPath);
        $media->setType($type);

        return $media;
    }

    /**
     * Compression WebP avec qualité adaptative
     */
    private function compressToWebp(string $sourcePath, string $destPath): void
    {
        $info = getimagesize($sourcePath);
        $mime = $info['mime'];

        // Charger l'image selon son type
        switch ($mime) {
            case 'image/jpeg':
                $src = imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $src = imagecreatefrompng($sourcePath);
                break;
            case 'image/webp':
                copy($sourcePath, $destPath);
                return;
            default:
                return; // Format non supporté
        }

        // Qualité adaptative selon la taille
        $fileSize = filesize($sourcePath);

        if ($fileSize > 5 * 1024 * 1024) {          // > 5 Mo
            $quality = 60;
        } elseif ($fileSize > 2 * 1024 * 1024) {    // > 2 Mo
            $quality = 75;
        } else {
            $quality = 85;
        }

        // Compression WebP
        imagewebp($src, $destPath, $quality);

        imagedestroy($src);
    }

    /**
     * Miniature WebP
     */
    private function createThumbnail(string $sourcePath, string $destPath, int $width, int $height): void
    {
        $info = getimagesize($sourcePath);
        [$srcWidth, $srcHeight] = $info;

        $src = imagecreatefromwebp($sourcePath);

        $thumb = imagecreatetruecolor($width, $height);

        imagecopyresampled(
            $thumb, $src,
            0, 0, 0, 0,
            $width, $height,
            $srcWidth, $srcHeight
        );

        imagewebp($thumb, $destPath, 80);

        imagedestroy($src);
        imagedestroy($thumb);
    }

    /**
     * Suppression propre (image + miniature)
     */
    public function delete(Media $media): void
    {
        if (file_exists($media->getPath())) {
            unlink($media->getPath());
        }

        if ($media->getThumbnailPath() && file_exists($media->getThumbnailPath())) {
            unlink($media->getThumbnailPath());
        }
    }
}
