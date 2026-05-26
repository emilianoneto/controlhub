<?php

namespace App\Controllers;

use App\Repositories\UserRepository;

class HomeController
{
    public function index()
    {
        $repository = new UserRepository();

        $users = $repository->findAll();

        require_once __DIR__ . '/../Views/home.php';
    }

    public function store()
    {
        $repository = new UserRepository();

        $created = $repository->create(
            $_POST['name'],
            $_POST['email'],
            $_POST['password'],
            $_POST['role']
        );

        if ($created) {

            header('Location: /');

            exit;
        }

        echo 'Erro ao cadastrar usuário.';
    }
}