<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Repository\NotificationRepository;
use App\Service\AuditLogger;
use App\Service\NotificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/notifications')]
class NotificationController extends AbstractController
{
    #[Route('', name: 'api_notifications_list', methods: ['GET'])]
    public function list(NotificationRepository $repo): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return new JsonResponse(['error' => 'Unauthorized'], 401);
        }

        $notifications = $repo->findBy(
            ['user' => $user],
            ['createdAt' => 'DESC']
        );

        $data = array_map(function (Notification $n) {
            return [
                'id' => $n->getId(),
                'title' => $n->getTitle(),
                'message' => $n->getMessage(),
                'type' => $n->getType(),
                'isRead' => $n->isRead(),
                'createdAt' => $n->getCreatedAt()->format('c'),
                'actionUrl' => $n->getActionUrl(),
                'payload' => $n->getPayload(),
                'eventType' => $n->getEventType(),
            ];
        }, $notifications);

        return new JsonResponse($data);
    }

    #[Route('/{id}/read', name: 'api_notifications_read', methods: ['POST'])]
    public function read(
        Notification $notification,
        NotificationService $notificationService,
        AuditLogger $auditLogger
    ): JsonResponse {
        $user = $this->getUser();
        if (!$user || $notification->getUser() !== $user) {
            return new JsonResponse(['error' => 'Forbidden'], 403);
        }

        $notificationService->markAsRead($notification);

        $auditLogger->log(
            $user,
            'notification_read',
            [
                'notificationId' => $notification->getId(),
                'title' => $notification->getTitle()
            ]
        );

        return new JsonResponse(['status' => 'ok']);
    }

    #[Route('/read-all', name: 'api_notifications_read_all', methods: ['POST'])]
    public function readAll(
        NotificationService $notificationService,
        AuditLogger $auditLogger
    ): JsonResponse {
        $user = $this->getUser();
        if (!$user) {
            return new JsonResponse(['error' => 'Unauthorized'], 401);
        }

        $notificationService->markAllAsRead($user);

        $auditLogger->log(
            $user,
            'notifications_read_all',
            [
                'userId' => $user->getId()
            ]
        );

        return new JsonResponse(['status' => 'ok']);
    }
}
