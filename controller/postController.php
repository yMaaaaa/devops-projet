<?php
require_once __DIR__ . '/../model/post.php';
require_once __DIR__ . '/../dao/postDAO.php';   // à adapter selon l'emplacement réel
require_once __DIR__ . '/../dao/UserDAO.php';   // à adapter selon l'emplacement réel

class PostController {

    private PostDAO $postDAO;
    private UserDAO $userDAO;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->postDAO = new PostDAO();
        $this->userDAO = new UserDAO();
    }

    /**
     * Affiche un post.
     * URL : index.php?controller=post&action=show&id=12
     */
    public function show(): void {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === null || $id === false || $id <= 0) {
            $this->erreur(400, "Identifiant de post invalide.");
            return;
        }

        $post = $this->postDAO->findById($id);

        if ($post === null) {
            $this->erreur(404, "Ce post n'existe pas.");
            return;
        }

        // Variable disponible dans la vue : $post
        require __DIR__ . '/../view/post/show.php';
    }

    /**
     * GET  : affiche le formulaire de création.
     * POST : traite le formulaire et enregistre le post.
     * URL : index.php?controller=post&action=create
     */
    public function create(): void {
        // Il faut être connecté pour publier un post
        $user = $this->getUtilisateurConnecte();
        if ($user === null) {
            $this->redirection('index.php?controller=user&action=login');
            return;
        }

        $erreurs = [];
        $valeurs = ['titre' => '', 'description' => '', 'projet' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Protection CSRF : le formulaire doit renvoyer le jeton de la session
            if (!$this->jetonCsrfValide($_POST['csrf_token'] ?? '')) {
                $this->erreur(403, "Requête invalide, veuillez recharger la page.");
                return;
            }

            $valeurs['titre']       = trim($_POST['titre'] ?? '');
            $valeurs['description'] = trim($_POST['description'] ?? '');
            $valeurs['projet']      = trim($_POST['projet'] ?? '');

            try {
                // Les setters de Post vérifient les données (vide, longueur...)
                $post = new Post(
                    titre: $valeurs['titre'],
                    user: $user,
                    projet: $valeurs['projet'],
                    description: $valeurs['description'] !== '' ? $valeurs['description'] : null,
                );

                $id = $this->postDAO->creatPost($post);

                // Post/Redirect/Get : évite de recréer le post si l'utilisateur actualise la page
                $this->redirection('index.php?controller=post&action=show&id=' . $id);
                return;

            } catch (InvalidArgumentException $e) {
                $erreurs[] = $e->getMessage();
            } catch (PDOException $e) {
                error_log($e->getMessage()); // on ne montre jamais l'erreur SQL à l'utilisateur
                $erreurs[] = "Une erreur est survenue lors de l'enregistrement du post.";
            }
        }

        // Variables disponibles dans la vue : $erreurs, $valeurs, $csrfToken
        $csrfToken = $this->getJetonCsrf();
        require __DIR__ . '/../view/post/create.php';
    }

    // --- Méthodes utilitaires ---

    /**
     * Renvoie l'utilisateur connecté, ou null.
     * Suppose que l'id de l'utilisateur est stocké dans $_SESSION['user_id'] à la connexion.
     */
    private function getUtilisateurConnecte(): ?User {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        return $this->userDAO->findById((int) $_SESSION['user_id']);
    }

    private function getJetonCsrf(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    private function jetonCsrfValide(string $jeton): bool {
        return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $jeton);
    }

    private function redirection(string $url): void {
        header('Location: ' . $url);
        exit;
    }

    private function erreur(int $code, string $message): void {
        http_response_code($code);
        echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    }
}