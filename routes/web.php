<?php

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\EquipmentController;
use App\Controllers\DashboardController;
use App\Controllers\AuditController;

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

    $controller = new DashboardController();

    $controller->index();
});

$router->get('/logout', function () {

    $controller = new AuthController();

    $controller->logout();
});

$router->get('/equipments', function () {

    $controller = new EquipmentController();

    $controller->index();
});

$router->post('/equipments', function () {

    $controller = new EquipmentController();

    $controller->store();
});

$router->post('/equipments/delete', function () {

    $controller = new EquipmentController();

    $controller->destroy();
});

$router->get('/equipments/edit', function () {

    $controller = new EquipmentController();

    $controller->edit();
});

$router->post('/equipments/update', function () {

    $controller = new EquipmentController();

    $controller->update();
});

$router->get('/audit', function () {

    $controller =
        new AuditController();

    $controller->index();
});

$router->dispatch();