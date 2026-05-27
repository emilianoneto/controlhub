<?php

namespace App\Controllers;

use App\Middlewares\AuthMiddleware;
use App\Repositories\AuditRepository;

class AuditController
{
    public function index()
    {
        AuthMiddleware::handle();

        $repository =
            new AuditRepository();

        $logs =
            $repository->all();

        require_once __DIR__
            . '/../Views/audit/index.php';
    }
}