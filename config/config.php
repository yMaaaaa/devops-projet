<?php

declare(strict_types=1);

use App\Core\Env;

/**
 * Configuration centrale de l'application.
 * Les valeurs proviennent du fichier .env (voir .env.example).
 */
return [
    'app' => [
        'name'      => Env::get('APP_NAME', 'Ludik Serious'),
        'debug'     => Env::get('APP_DEBUG', 'false') === 'true',
        'base_path' => rtrim((string) Env::get('APP_BASE_PATH', ''), '/'),
    ],

    'db' => [
        'host'     => Env::get('DB_HOST', '127.0.0.1'),
        'port'     => (int) Env::get('DB_PORT', '3306'),
        'name'     => Env::get('DB_NAME', 'ludik_serious'),
        'user'     => Env::get('DB_USER', 'root'),
        'password' => Env::get('DB_PASSWORD', ''),
        'charset'  => 'utf8mb4',
    ],
];
