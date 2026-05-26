<?php

namespace App\Controllers;

use App\Middlewares\AuthMiddleware;
use App\Repositories\UserRepository;

class AuthController
{
    public function loginPage()
    {
        require_once __DIR__ . '/../Views/login.php';
    }

    public function login()
    {
        $repository = new UserRepository();

        $user = $repository->findByEmail(
            $_POST['email']
        );

        if (!$user) {

            echo 'Usuário não encontrado.';

            return;
        }

        $passwordIsValid = password_verify(
            $_POST['password'],
            $user['password']
        );

        if (!$passwordIsValid) {

            echo 'Senha inválida.';

            return;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        header('Location: /dashboard');

        exit;
    }

    public function dashboard()
    {
        AuthMiddleware::handle();

        $user = $_SESSION['user'];

        require_once __DIR__ . '/../Views/dashboard.php';
    }

        public function logout()
    {
        session_destroy();

        header('Location: /login');

        exit;
    }
}