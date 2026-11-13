<?php

declare(strict_types=1);

use App\Controller\AuthController;
use App\Controller\CommentaireController;
use App\Controller\HomeController;
use App\Controller\PostController;
use App\Controller\ProfilController;
use App\Controller\ProjetController;
use App\Core\Router;

/**
 * Table de routage : URL + méthode HTTP  =>  [Contrôleur, action].
 * Les segments {param} sont passés en argument à l'action.
 * L'ordre compte : la première route qui correspond est utilisée.
 */
return static function (Router $router): void {
    // Accueil
    $router->get('/', [HomeController::class, 'index']);

    // Authentification (identifiant : nom.prenom)
    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->get('/register', [AuthController::class, 'showRegister']);
    $router->post('/register', [AuthController::class, 'register']);
    $router->post('/logout', [AuthController::class, 'logout']);

    // Profil de l'utilisateur connecté
    $router->get('/profil', [ProfilController::class, 'show']);
    $router->post('/profil', [ProfilController::class, 'update']);
    $router->post('/profil/password', [ProfilController::class, 'updatePassword']);

    // Posts
    $router->get('/posts', [PostController::class, 'index']);
    $router->get('/posts/create', [PostController::class, 'create']);   // avant /posts/{id}
    $router->post('/posts', [PostController::class, 'store']);
    $router->get('/posts/{id}', [PostController::class, 'show']);
    $router->get('/posts/{id}/edit', [PostController::class, 'edit']);
    $router->post('/posts/{id}/update', [PostController::class, 'update']);
    $router->post('/posts/{id}/delete', [PostController::class, 'destroy']);

    // Commentaires
    $router->post('/posts/{id}/commentaires', [CommentaireController::class, 'store']);
    $router->post('/commentaires/{id}/delete', [CommentaireController::class, 'destroy']);

    // Projets
    $router->get('/projets', [ProjetController::class, 'index']);
    $router->get('/projets/{id}', [ProjetController::class, 'show']);
};
