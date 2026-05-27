<?php

namespace App\Controllers;

use App\Repositories\EquipmentRepository;
use App\Repositories\UserRepository;
use App\Middlewares\AuthMiddleware;

class DashboardController
{
    public function index()
    {
        AuthMiddleware::handle();

        $equipmentRepository =
            new EquipmentRepository();

        $userRepository =
            new UserRepository();

        $totalEquipments =
            $equipmentRepository->countAll();

        $activeEquipments =
            $equipmentRepository
                ->countByStatus('active');

        $maintenanceEquipments =
            $equipmentRepository
                ->countByStatus('maintenance');

        $damagedEquipments =
            $equipmentRepository
                ->countByStatus('damaged');

        $discardedEquipments =
            $equipmentRepository
                ->countByStatus('discarded');

        $totalUsers =
            $userRepository->countAll();

        require_once __DIR__
            . '/../Views/dashboard/index.php';
    }
}