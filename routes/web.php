<?php

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;

$router = new Router();

$router->get('/', function () {

    $controller = new HomeController();

    $controller->index();
});

$router->post('/users', function () {

    $controller = new HomeController();

    $controller->store();
});

$router->get('/login', function () {

    $controller = new AuthController();

    $controller->loginPage();
});

$router->post('/login', function () {

    $controller = new AuthController();

    $controller->login();
});

$router->get('/dashboard', function () {

    $controller = new AuthController();

    $controller->dashboard();
});

$router->get('/logout', function () {

    $controller = new AuthController();

    $controller->logout();
});

$router->dispatch();