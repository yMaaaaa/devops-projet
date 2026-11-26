<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../dao/postDAO.php';

class HomeController extends Controller {

    /**
     * Page d'accueil publique (landing page) : présentation de la plateforme, aucun post.
     * URL : index.php
     */
    public function index(): void {
        $this->render('index');
    }

    /**
     * Fil d'actualité : uniquement les posts de l'utilisateur connecté.
     * Réservé aux utilisateurs connectés.
     * URL : index.php?controller=home&action=feed
     */
    public function feed(): void {
        $user = $this->getUtilisateurConnecte();
        if ($user === null) {
            $this->redirection('index.php?controller=user&action=login');
        }

        $posts  = [];
        $erreur = null;

        try {
            $posts = (new PostDAO())->findByUser($user->getId());
        } catch (PDOException $e) {
            error_log($e->getMessage()); // le détail SQL reste dans les logs
            $erreur = "Impossible de charger les publications pour le moment.";
        }

        $this->render('feed', [
            'posts'  => $posts,
            'erreur' => $erreur,
        ]);
    }
}
