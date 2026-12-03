<?php
/**
 * Point d'entrée unique de l'application (front controller).
 *
 * Toutes les requêtes passent par ce fichier, qui choisit le contrôleur
 * et l'action à exécuter à partir de l'URL :
 *   index.php                                    -> page d'accueil (landing page publique)
 *   index.php?controller=home&action=feed        -> mes publications (connexion obligatoire)
 *   index.php?controller=post&action=create      -> formulaire de création d'un post
 *   index.php?controller=post&action=edit&id=N   -> modification d'un post (auteur uniquement)
 *   index.php?controller=post&action=delete      -> suppression d'un post (POST)
 *   index.php?controller=user&action=login       -> connexion
 *   index.php?controller=user&action=register    -> création de compte
 *   index.php?controller=user&action=logout      -> déconnexion (POST)
 *   index.php?controller=admin&action=login      -> connexion administrateur
 *   index.php?controller=admin&action=panel      -> panneau administrateur (rôle Administrateur)
 *   index.php?controller=admin&action=createUser -> création de compte par l'admin (POST)
 *   index.php?controller=admin&action=createProjet -> création de projet par l'admin (POST)
 *
 * IMPORTANT : les fichiers des dossiers view/ et controller/ ne doivent jamais
 * être appelés directement dans un lien ou un formulaire : toujours passer par index.php.
 */

// Afficher les erreurs uniquement en développement (mettre false en production)
const MODE_DEV = true;
ini_set('display_errors', MODE_DEV ? '1' : '0');
error_reporting(E_ALL);

// Fuseau horaire de l'application (sinon les dates sont en heure UTC)
date_default_timezone_set('Europe/Paris');

// Liste blanche des routes autorisées : contrôleur => actions possibles.
// Seules ces combinaisons peuvent être appelées depuis l'URL.
$routes = [
    'home' => ['index', 'feed'],
    'post' => ['create', 'edit', 'delete'],
    'user' => ['login', 'register', 'logout'],
    'admin' => ['login', 'panel', 'createUser', 'createProjet'],
];

$controller = $_GET['controller'] ?? 'home';
$action     = $_GET['action'] ?? 'index';

if (!is_string($controller) || !is_string($action)
    || !isset($routes[$controller])
    || !in_array($action, $routes[$controller], true)) {
    http_response_code(404);
    echo '<p>Page introuvable.</p>';
    exit;
}

try {
    switch ($controller) {

        case 'home':
            require_once __DIR__ . '/../controller/HomeController.php';
            (new HomeController())->$action();
            break;

        case 'post':
            require_once __DIR__ . '/../controller/postController.php';
            (new PostController())->$action();   // sûr : $action vient de la liste blanche
            break;

        case 'user':
            require_once __DIR__ . '/../controller/UserController.php';
            (new UserController())->$action();
            break;

        case 'admin':
            require_once __DIR__ . '/../controller/AdminController.php';
            (new AdminController())->$action();
            break;
    }

} catch (Throwable $e) {
    // On garde le détail dans les logs, jamais affiché à l'utilisateur en production
    error_log($e->getMessage() . ' dans ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo MODE_DEV
        ? '<pre>' . htmlspecialchars((string) $e, ENT_QUOTES, 'UTF-8') . '</pre>'
        : '<p>Une erreur est survenue, veuillez réessayer plus tard.</p>';
}
