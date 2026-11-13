<?php

declare(strict_types=1);

namespace App\Core;

use App\Model\Enum\Role;

/**
 * Contrôleur de base : utilitaires communs à tous les contrôleurs.
 */
abstract class Controller
{
    /** Rend une vue ; la barre de navigation verticale est ajoutée automatiquement. */
    protected function render(string $view, array $data = []): void
    {
        View::render($view, $data + ['navBar' => NavBar::data()]);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    /** Lit un champ POST sous forme de chaîne nettoyée. */
    protected function input(string $key, string $default = ''): string
    {
        $value = $_POST[$key] ?? $default;

        return is_string($value) ? trim($value) : $default;
    }

    /** Lit un paramètre de l'URL (?key=...). */
    protected function query(string $key, string $default = ''): string
    {
        $value = $_GET[$key] ?? $default;

        return is_string($value) ? trim($value) : $default;
    }

    protected function requireAuth(): void
    {
        if (!Auth::check()) {
            Session::flash('warning', 'Veuillez vous connecter pour continuer.');
            $this->redirect('/login');
        }
    }

    protected function requireRole(Role ...$roles): void
    {
        $this->requireAuth();
        if (!Auth::hasRole(...$roles)) {
            $this->abort(403, "Vous n'avez pas les droits pour effectuer cette action.");
        }
    }

    /** Protège les formulaires POST contre les attaques CSRF. */
    protected function verifyCsrf(): void
    {
        $token = $_POST['_csrf'] ?? '';
        if (!is_string($token) || !hash_equals(Session::csrfToken(), $token)) {
            $this->abort(419, 'Votre session a expiré, veuillez réessayer.');
        }
    }

    protected function abort(int $code, string $message = 'Une erreur est survenue.'): never
    {
        http_response_code($code);
        $this->render('errors/error', [
            'title'   => 'Erreur ' . $code,
            'code'    => $code,
            'message' => $message,
        ]);
        exit;
    }
}
