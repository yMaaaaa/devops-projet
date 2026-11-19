<?php
require_once __DIR__ . '/../dao/UserDAO.php';

/**
 * Classe mère de tous les contrôleurs.
 * Regroupe ce qui sert partout : session, utilisateur connecté,
 * protection CSRF, affichage des vues, redirections et erreurs.
 */
abstract class Controller {

    protected UserDAO $userDAO;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            // Cookie de session protégé : pas lisible en JavaScript, pas envoyé depuis un autre site
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            ]);
            session_start();
        }
        $this->userDAO = new UserDAO();
    }

    /**
     * Renvoie l'utilisateur connecté, ou null.
     * L'id de l'utilisateur est stocké dans $_SESSION['user_id'] à la connexion.
     */
    protected function getUtilisateurConnecte(): ?User {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        return $this->userDAO->findById((int) $_SESSION['user_id']);
    }

    /**
     * Affiche une vue du dossier view/ en lui passant des variables.
     * Exemple : $this->render('createPost', ['erreurs' => $erreurs]);
     * Toutes les vues reçoivent aussi $utilisateurConnecte et $csrfToken.
     */
    protected function render(string $vue, array $donnees = []): void {
        $donnees['utilisateurConnecte'] = $this->getUtilisateurConnecte();
        $donnees['csrfToken']           = $this->getJetonCsrf();
        extract($donnees);
        require __DIR__ . '/../view/' . $vue . '.php';
    }

    protected function getJetonCsrf(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function jetonCsrfValide(mixed $jeton): bool {
        return is_string($jeton)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $jeton);
    }

    protected function redirection(string $url): never {
        header('Location: ' . $url);
        exit;
    }

    protected function erreur(int $code, string $message): void {
        http_response_code($code);
        echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    }
}
