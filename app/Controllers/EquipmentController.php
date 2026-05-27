<?php

namespace App\Controllers;

use App\Repositories\EquipmentRepository;
use App\Repositories\UserRepository;
use App\Middlewares\AuthMiddleware;
use App\Services\AuditService;

class EquipmentController
{
    public function index()
    {
        AuthMiddleware::handle();

        $equipmentRepository = new EquipmentRepository();

        $userRepository = new UserRepository();

        $equipments = $equipmentRepository->findAll();

        $users = $userRepository->findAll();

        require_once __DIR__ . '/../Views/equipments/index.php';
    }

  public function store()
{
    AuthMiddleware::handle();

    $repository =
        new EquipmentRepository();

    $created =
        $repository->create($_POST);

    if ($created) {

        $auditService =
            new AuditService();

        $auditService->log(

            $_SESSION['user']['id'],

            'CREATE',

            'EQUIPMENT',

            null,

            'Equipamento criado: '
                . $_POST['name']
        );

        header('Location: /equipments');

        exit;
    }

    echo 'Erro ao cadastrar equipamento.';
}
public function destroy()
{
    AuthMiddleware::handle();

    $repository =
        new EquipmentRepository();

    $equipment =
        $repository->findById(
            (int) $_POST['id']
        );

    $deleted = $repository->delete(
        (int) $_POST['id']
    );

    if ($deleted) {

        $auditService =
            new AuditService();

        $auditService->log(

            $_SESSION['user']['id'],

            'DELETE',

            'EQUIPMENT',

            (int) $_POST['id'],

            'Equipamento removido: '
                . $equipment['name']
        );

        header('Location: /equipments');

        exit;
    }

    echo 'Erro ao excluir equipamento.';
}

public function edit()
{
    AuthMiddleware::handle();

    $equipmentRepository =
        new EquipmentRepository();

    $userRepository =
        new UserRepository();

    $equipment =
        $equipmentRepository->findById(
            (int) $_GET['id']
        );

    if (!$equipment) {

        echo 'Equipamento não encontrado.';

        return;
    }

    $users = $userRepository->findAll();

    require_once __DIR__
        . '/../Views/equipments/edit.php';
}

public function update()
{
    AuthMiddleware::handle();

    $repository =
        new EquipmentRepository();

    $updated = $repository->update(

        (int) $_POST['id'],

        $_POST
    );

    if ($updated) {

        $auditService =
            new AuditService();

        $auditService->log(

            $_SESSION['user']['id'],

            'UPDATE',

            'EQUIPMENT',

            (int) $_POST['id'],

            'Equipamento atualizado: '
                . $_POST['name']
        );

        header('Location: /equipments');

        exit;
    }

    echo 'Erro ao atualizar equipamento.';
}

}