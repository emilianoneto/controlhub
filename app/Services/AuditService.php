<?php

namespace App\Services;

use App\Repositories\AuditRepository;

class AuditService
{
    private AuditRepository $auditRepository;

    public function __construct()
    {
        $this->auditRepository =
            new AuditRepository();
    }

    public function log(

        ?int $userId,

        string $action,

        string $entity,

        ?int $entityId,

        string $description

    ): void
    {
        $this->auditRepository->create([

            'user_id'
                => $userId,

            'action'
                => $action,

            'entity'
                => $entity,

            'entity_id'
                => $entityId,

            'description'
                => $description
        ]);
    }
}