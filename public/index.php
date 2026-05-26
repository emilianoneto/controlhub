<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\App;

App::loadEnvironment();

require_once __DIR__ . '/../routes/web.php';