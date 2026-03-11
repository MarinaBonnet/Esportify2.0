<?php

namespace App\Service;

use App\Entity\Notification;
use App\Entity\User;
use App\Entity\GameMatch;
use Doctrine\ORM\EntityManagerInterface;

class NotificationService
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function notify(
        User $user,
        string $title,
        string $message,
        string $type = 'info',
        ?string $eventType = null,
        ?string $actionUrl = null,
        ?array $payload = null
    ): Notification {
        $notification = new Notification();
        $notification->setUser($user);
        $notification->setTitle($title);
        $notification->setMessage($message);
        $notification->setType($type);
        $notification->setEventType($eventType);
        $notification->setActionUrl($actionUrl);
        $notification->setPayload($payload);
        $notification->setIsRead(false);

        $this->em->persist($notification);
        $this->em->flush();

        return $notification;
    }

    public function notifyMatchStarting(User $user, GameMatch $match): Notification
    {
        return $this->notify(
            user: $user,
            title: 'Votre match va commencer',
            message: 'Le match "' . $match->getName() . '" commence bientôt.',
            type: 'warning',
            eventType: 'match_start',
            actionUrl: '/match/' . $match->getId() . '/join',
            payload: [
                'matchId' => $match->getId(),
                'startAt' => $match->getStartAt()?->format('c'),
            ]
        );
    }

    public function markAsRead(Notification $notification): void
    {
        if (!$notification->isRead()) {
            $notification->setIsRead(true);
            $this->em->flush();
        }
    }

    public function markAllAsRead(User $user): void
    {
        $repo = $this->em->getRepository(Notification::class);
        $notifications = $repo->findBy(['user' => $user, 'isRead' => false]);

        foreach ($notifications as $notification) {
            $notification->setIsRead(true);
        }

        $this->em->flush();
    }
}
