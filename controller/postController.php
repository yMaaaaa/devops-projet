<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../model/post.php';
require_once __DIR__ . '/../dao/postDAO.php';

class PostController extends Controller {

    private PostDAO $postDAO;

    public function __construct() {
        parent::__construct();   // session + UserDAO
        $this->postDAO = new PostDAO();
    }

    /**
     * GET  : affiche le formulaire de création (view/createPost.php).
     * POST : traite le formulaire, enregistre le post puis revient à l'accueil.
     * URL : index.php?controller=post&action=create
     */
    public function create(): void {
        // Il faut être connecté pour publier un post
        $user = $this->getUtilisateurConnecte();
        if ($user === null) {
            $this->redirection('index.php?controller=user&action=login');
        }

        $erreurs = [];
        $valeurs = ['titre' => '', 'description' => '', 'projet' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Protection CSRF : le formulaire doit renvoyer le jeton de la session
            if (!$this->jetonCsrfValide($_POST['csrf_token'] ?? '')) {
                $this->erreur(403, "Requête invalide, veuillez recharger la page.");
                return;
            }

            $valeurs['titre']       = trim((string) ($_POST['titre'] ?? ''));
            $valeurs['description'] = trim((string) ($_POST['description'] ?? ''));
            $valeurs['projet']      = trim((string) ($_POST['projet'] ?? ''));

            try {
                // Les setters de Post vérifient les données (vide, longueur...)
                $post = new Post(
                    titre: $valeurs['titre'],
                    user: $user,
                    projet: $valeurs['projet'],
                    description: $valeurs['description'] !== '' ? $valeurs['description'] : null,
                );

                $this->postDAO->creatPost($post);

                // Retour à l'accueil pour voir le post dans le fil d'actualité
                // (Post/Redirect/Get : actualiser la page ne recrée pas le post)
                $this->redirection('index.php');

            } catch (InvalidArgumentException $e) {
                $erreurs[] = $e->getMessage();
            } catch (PDOException $e) {
                error_log($e->getMessage()); // on ne montre jamais l'erreur SQL à l'utilisateur
                $erreurs[] = "Une erreur est survenue lors de l'enregistrement du post.";
            }
        }

        $this->render('createPost', [
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
        ]);
    }
}
