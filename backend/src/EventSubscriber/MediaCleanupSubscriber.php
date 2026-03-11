<?php

namespace App\EventSubscriber;

use App\Entity\Player;
use App\Entity\Team;
use App\Entity\Tournament;
use App\Service\MediaRemover;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Event\LifecycleEventArgs;
use Doctrine\ORM\Events;

class MediaCleanupSubscriber implements EventSubscriber
{
    public function __construct(private MediaRemover $mediaRemover) {}

    public function getSubscribedEvents(): array
    {
        return [
            Events::preRemove,
        ];
    }

    public function preRemove(LifecycleEventArgs $args): void
    {
        $entity = $args->getEntity();

        // Player supprimé → supprimer avatar
        if ($entity instanceof Player && $entity->getAvatar()) {
            $this->mediaRemover->remove($entity->getAvatar());
        }

        // Team supprimée → supprimer logo
        if ($entity instanceof Team && $entity->getLogo()) {
            $this->mediaRemover->remove($entity->getLogo());
        }

        // Tournament supprimé → supprimer bannière
        if ($entity instanceof Tournament && $entity->getBanner()) {
            $this->mediaRemover->remove($entity->getBanner());
        }
    }
}
