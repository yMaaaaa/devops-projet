<?php
// public/index.php
// Point d'entrée UNIQUE de l'application (front controller) :
// toutes les URL arrivent ici, puis le routeur appelle le bon contrôleur.

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\ErrorController;
use App\Controllers\HistoryController;
use App\Controllers\HomeController;
use App\Controllers\PostController;
use App\Controllers\ProfileController;
use App\Controllers\SearchController;
use App\Core\Router;
use App\Core\Session;

require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../controllers/HomeController.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/PostController.php';
require_once __DIR__ . '/../controllers/SearchController.php';
require_once __DIR__ . '/../controllers/HistoryController.php';
require_once __DIR__ . '/../controllers/ProfileController.php';
require_once __DIR__ . '/../controllers/ErrorController.php';

Session::start();

$router = new Router();

// Définition des routes : méthode HTTP, URL, contrôleur, action
$router->add('GET',  '/',         HomeController::class,    'index');

$router->add('GET',  '/login',    AuthController::class,    'showLogin');
$router->add('POST', '/login',    AuthController::class,    'login');
$router->add('GET',  '/logout',   AuthController::class,    'logout');

$router->add('GET',  '/posts',    PostController::class,    'index');
$router->add('POST', '/posts',    PostController::class,    'store');

$router->add('GET',  '/search',   SearchController::class,  'index');

$router->add('GET',  '/history',  HistoryController::class, 'index');

$router->add('GET',  '/profile',  ProfileController::class, 'edit');
$router->add('POST', '/profile',  ProfileController::class, 'update');

// Aucune route ne correspond : page 404
$router->setNotFound(ErrorController::class, 'notFound');

$router->dispatch();
