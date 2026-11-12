<?php
// core/helpers.php
// Petites fonctions globales utilisées surtout par les vues.

declare(strict_types=1);

require_once __DIR__ . '/../config/env.php';

/**
 * Échappe une valeur pour l'afficher dans du HTML (protection XSS).
 */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Dossier web du front controller : '' avec "php -S ... -t public",
 * '/public' avec "php -S ..." lancé à la racine, '/mon-site/public' sous Wamp…
 */
function basePath(): string
{
    $directory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));

    return rtrim($directory, '/');
}

/**
 * Construit une URL de l'application : url('/posts') => /public/posts
 */
function url(string $path = '/'): string
{
    return basePath() . '/' . ltrim($path, '/');
}

/**
 * URL d'un fichier statique de public/assets : asset('css/style.css')
 */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['user']['id']);
}

function csrfToken(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

/**
 * Les dates sont stockées en UTC : on les convertit dans le fuseau d'affichage.
 */
function formatDate(string $date): string
{
    $dateTime = new DateTimeImmutable($date, new DateTimeZone('UTC'));

    return $dateTime
        ->setTimezone(new DateTimeZone($_ENV['TIMEZONE'] ?? 'Europe/Paris'))
        ->format('d/m/Y à H:i');
}
