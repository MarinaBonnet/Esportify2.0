<?php

namespace App\Service;

use App\Entity\Media;

class MediaRemover
{
    public function remove(Media $media): void
    {
        $filePath = $media->getPath();

        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}
