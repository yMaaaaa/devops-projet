<?php
// core/Controller.php
// Contrôleur de base : tous les contrôleurs en héritent.

declare(strict_types=1);

namespace App\Core;

require_once __DIR__ . '/helpers.php';

abstract class Controller
{
    /**
     * Charge une vue en lui passant des données.
     */
    protected function render(string $view, array $data = []): void
    {
        // Rend les variables du tableau $data disponibles dans la vue
        extract($data);

        $viewPath = __DIR__ . '/../views/' . $view . '.php';

        if (!is_file($viewPath)) {
            throw new \RuntimeException("Vue introuvable : {$view}");
        }

        require $viewPath;
    }

    /**
     * Redirige vers une page de l'application puis arrête le script.
     */
    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    /**
     * Renvoie vers la page de connexion si personne n'est connecté.
     */
    protected function requireLogin(): void
    {
        if (!isLoggedIn()) {
            $this->redirect('/login');
        }
    }

    protected function currentUserId(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    /**
     * Vérifie le jeton CSRF envoyé par un formulaire POST.
     */
    protected function verifyCsrf(): void
    {
        if (!$this->isPost()) {
            return;
        }

        $token = (string) ($_POST['csrf'] ?? '');
        if (!hash_equals($_SESSION['_csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('Jeton CSRF invalide.');
        }
    }

    /**
     * Message « flash » : stocké en session puis affiché une seule fois.
     */
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    protected function pullFlash(string $type): ?string
    {
        $message = $_SESSION['flash'][$type] ?? null;
        unset($_SESSION['flash'][$type]);

        return $message;
    }
}
