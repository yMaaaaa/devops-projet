<?php

/**
 * Front controller : point d'entrée UNIQUE de l'application.
 * Toutes les requêtes HTTP passent par ce fichier, qui démarre l'app
 * puis délègue au routeur le choix du contrôleur à exécuter.
 */

declare(strict_types=1);

use App\Core\Database;
use App\Core\Env;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;

define('BASE_PATH', dirname(__DIR__));

$autoload = BASE_PATH . '/vendor/autoload.php';
if (!is_file($autoload)) {
    http_response_code(500);
    exit('Dépendances absentes : lancez "composer install" à la racine du projet.');
}
require $autoload;

// 1. Configuration
Env::load(BASE_PATH . '/.env');
$config = require BASE_PATH . '/config/config.php';

ini_set('display_errors', $config['app']['debug'] ? '1' : '0');
error_reporting(E_ALL);

// 2. Services
Session::start();
Database::configure($config['db']);
View::setPath(BASE_PATH . '/views');

// 3. Routage
$router = new Router($config['app']['base_path']);
(require BASE_PATH . '/config/routes.php')($router);

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);

    $message = $e instanceof PDOException
        ? 'Impossible de joindre la base de données.'
        : 'Une erreur interne est survenue.';

    View::render('errors/error', [
        'title'   => 'Erreur serveur',
        'code'    => 500,
        'message' => $message,
        'debug'   => $config['app']['debug'] ? (string) $e : null,
    ]);
}
