<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../model/post.php';
require_once __DIR__ . '/../dao/postDAO.php';
require_once __DIR__ . '/../dao/ProjetDAO.php';

class PostController extends Controller {

    private PostDAO $postDAO;

    public function __construct() {
        parent::__construct();   // session + UserDAO
        $this->postDAO = new PostDAO();
    }

    /**
     * GET  : affiche le formulaire de création (view/createPost.php).
     * POST : traite le formulaire, enregistre le post puis revient au fil d'actualité.
     * Le projet est choisi dans une liste déroulante (projets créés par un administrateur).
     * URL : index.php?controller=post&action=create
     */
    public function create(): void {
        // Il faut être connecté pour publier un post
        $user = $this->getUtilisateurConnecte();
        if ($user === null) {
            $this->redirection('index.php?controller=user&action=login');
        }

        $erreurs = [];
        $valeurs = ['titre' => '', 'description' => '', 'projet' => ''];   // 'projet' = id du projet choisi

        $projetDAO = new ProjetDAO();
        $projets   = $projetDAO->getAll();   // contenu de la liste déroulante

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Protection CSRF : le formulaire doit renvoyer le jeton de la session
            if (!$this->jetonCsrfValide($_POST['csrf_token'] ?? '')) {
                $this->erreur(403, "Requête invalide, veuillez recharger la page.");
                return;
            }

            $valeurs['titre']       = trim((string) ($_POST['titre'] ?? ''));
            $valeurs['description'] = trim((string) ($_POST['description'] ?? ''));
            $valeurs['projet']      = (string) ($_POST['projet'] ?? '');

            try {
                // Vérification côté serveur : l'id envoyé doit correspondre à un projet existant
                // (la liste déroulante peut être modifiée à la main dans le navigateur)
                $idProjet = filter_var($valeurs['projet'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                $projet   = $idProjet === false ? null : $projetDAO->findById($idProjet);
                if ($projet === null) {
                    throw new InvalidArgumentException("Veuillez choisir un projet dans la liste.");
                }

                // Les setters de Post vérifient les données (vide, longueur...)
                $post = new Post(
                    titre: $valeurs['titre'],
                    user: $user,
                    projet: $projet,
                    description: $valeurs['description'] !== '' ? $valeurs['description'] : null,
                );

                $this->postDAO->creatPost($post);

                // Retour au fil d'actualité pour voir le nouveau post
                // (Post/Redirect/Get : actualiser la page ne recrée pas le post)
                $this->redirection('index.php?controller=home&action=feed');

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
            'projets' => $projets,
        ]);
    }

    /**
     * GET  : affiche le formulaire pré-rempli avec le post à modifier.
     * POST : enregistre les modifications puis revient au fil d'actualité.
     * Seul l'auteur du post peut le modifier.
     * URL : index.php?controller=post&action=edit&id=N
     */
    public function edit(): void {
        $user = $this->getUtilisateurConnecte();
        if ($user === null) {
            $this->redirection('index.php?controller=user&action=login');
        }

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

        // Vérification côté serveur : cacher le bouton dans la vue ne suffit pas
        if ($post->getUser()->getId() !== $user->getId()) {
            $this->erreur(403, "Vous ne pouvez modifier que vos propres posts.");
            return;
        }

        $erreurs = [];
        $valeurs = [
            'titre'       => $post->getTitre(),
            'description' => $post->getDescription() ?? '',
            'projet'      => (string) $post->getProjet()->getId(),
        ];

        $projetDAO = new ProjetDAO();
        $projets   = $projetDAO->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!$this->jetonCsrfValide($_POST['csrf_token'] ?? '')) {
                $this->erreur(403, "Requête invalide, veuillez recharger la page.");
                return;
            }

            $valeurs['titre']       = trim((string) ($_POST['titre'] ?? ''));
            $valeurs['description'] = trim((string) ($_POST['description'] ?? ''));
            $valeurs['projet']      = (string) ($_POST['projet'] ?? '');

            try {
                $idProjet = filter_var($valeurs['projet'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                $projet   = $idProjet === false ? null : $projetDAO->findById($idProjet);
                if ($projet === null) {
                    throw new InvalidArgumentException("Veuillez choisir un projet dans la liste.");
                }

                // Les setters de Post vérifient les données (vide, longueur...)
                $post->setTitre($valeurs['titre']);
                $post->setDescription($valeurs['description'] !== '' ? $valeurs['description'] : null);
                $post->setProjet($projet);

                $this->postDAO->modifier($post);

                $this->redirection('index.php?controller=home&action=feed');

            } catch (InvalidArgumentException $e) {
                $erreurs[] = $e->getMessage();
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $erreurs[] = "Une erreur est survenue lors de la modification du post.";
            }
        }

        // Même formulaire que la création, en mode modification
        $this->render('createPost', [
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
            'projets' => $projets,
            'idPost'  => $id,
        ]);
    }

    /**
     * Supprime un post. Seul l'auteur du post peut le supprimer.
     * Uniquement en POST avec le jeton CSRF (un simple lien ne doit jamais supprimer quelque chose).
     * URL : index.php?controller=post&action=delete  (id du post envoyé dans le formulaire)
     */
    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirection('index.php?controller=home&action=feed');
        }

        if (!$this->jetonCsrfValide($_POST['csrf_token'] ?? '')) {
            $this->erreur(403, "Requête invalide, veuillez recharger la page.");
            return;
        }

        $user = $this->getUtilisateurConnecte();
        if ($user === null) {
            $this->redirection('index.php?controller=user&action=login');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id === null || $id === false || $id <= 0) {
            $this->erreur(400, "Identifiant de post invalide.");
            return;
        }

        $post = $this->postDAO->findById($id);
        if ($post === null) {
            $this->erreur(404, "Ce post n'existe pas.");
            return;
        }

        // Vérification côté serveur : cacher le bouton dans la vue ne suffit pas,
        // n'importe qui peut envoyer la requête à la main.
        if ($post->getUser()->getId() !== $user->getId()) {
            $this->erreur(403, "Vous ne pouvez supprimer que vos propres posts.");
            return;
        }

        $this->postDAO->supprimer($id);

        $this->redirection('index.php?controller=home&action=feed');
    }
}
