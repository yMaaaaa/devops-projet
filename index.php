<?php

/**
 * Point d'entrée à la racine du projet.
 *
 * Permet de lancer l'app directement depuis la racine :
 *     php -S localhost:8000 index.php
 *
 * - Les fichiers statiques (CSS, JS, images) sont servis depuis public/.
 * - Tout le reste est délégué au front controller public/index.php,
 *   qui affiche la page d'accueil (home) pour l'URL "/".
 *
 * Les fichiers sensibles de la racine (.env, config/, src/...) ne sont jamais
 * servis : seul le contenu de public/ est accessible.
 */

declare(strict_types=1);

$publicDir = __DIR__ . '/public';
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

// Fichier statique existant dans public/ (ex : /assets/css/app.css)
$file = realpath($publicDir . $path);
if (
    $path !== '/'
    && $file !== false
    && is_file($file)
    && str_starts_with($file, realpath($publicDir) . DIRECTORY_SEPARATOR)
    && pathinfo($file, PATHINFO_EXTENSION) !== 'php'
) {
    if (PHP_SAPI === 'cli-server') {
        $types = [
            'css' => 'text/css', 'js' => 'application/javascript', 'svg' => 'image/svg+xml',
            'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
            'gif' => 'image/gif', 'webp' => 'image/webp', 'ico' => 'image/x-icon',
        ];
        header('Content-Type: ' . ($types[strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? 'application/octet-stream'));
    }
    readfile($file);
    return;
}

// Sinon : l'application (routeur MVC) -> "/" affiche la page home
require $publicDir . '/index.php';
