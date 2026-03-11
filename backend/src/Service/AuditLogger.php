<?php

namespace App\Service;

use App\Entity\AuditLog;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class AuditLogger
{
    public function __construct(private EntityManagerInterface $em) {}

    public function log(
        ?User $user,
        string $action,
        ?array $details = null
    ): void {
        $log = new AuditLog();
        $log->setUser($user);
        $log->setAction($action);
        $log->setDetails($details);

        $this->em->persist($log);
        $this->em->flush();
    }
}
