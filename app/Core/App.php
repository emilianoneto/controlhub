<?php

namespace App\Core;

use Dotenv\Dotenv;

class App
{
    public static function loadEnvironment(): void
    {
        $dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));

        $dotenv->load();
    }
}