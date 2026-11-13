<?php

declare(strict_types=1);

use App\Core\Env;
use App\Core\Session;

/**
 * Fonctions utilitaires globales, utilisées principalement dans les vues.
 */

/** Échappe une valeur pour l'afficher sans risque XSS. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Construit une URL interne en tenant compte de APP_BASE_PATH. */
function url(string $path = '/'): string
{
    $base = rtrim((string) Env::get('APP_BASE_PATH', ''), '/');

    return $base . '/' . ltrim($path, '/');
}

/** Champ caché contenant le jeton CSRF, à placer dans chaque formulaire POST. */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Session::csrfToken()) . '">';
}

/** Formate une date pour l'affichage. */
function format_date(?DateTimeInterface $date, string $format = 'd/m/Y'): string
{
    return $date?->format($format) ?? '';
}
