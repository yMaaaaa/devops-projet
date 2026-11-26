<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../dao/postDAO.php';

class HomeController extends Controller {

    /**
     * Page d'accueil : fil d'actualité avec tous les posts.
     * URL : index.php
     */
    public function index(): void {
        $posts  = [];
        $erreur = null;

        try {
            $posts = (new PostDAO())->findAll();
        } catch (PDOException $e) {
            error_log($e->getMessage()); // le détail SQL reste dans les logs
            $erreur = "Impossible de charger les publications pour le moment.";
        }

        $this->render('index', [
            'posts'  => $posts,
            'erreur' => $erreur,
        ]);
    }
}
