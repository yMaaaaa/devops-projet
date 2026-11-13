<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\DAO\CommentaireDAO;
use App\DAO\PostDAO;
use App\DAO\ProjetDAO;
use App\Model\Post;

class PostController extends Controller
{
    private PostDAO $postDAO;
    private CommentaireDAO $commentaireDAO;
    private ProjetDAO $projetDAO;

    public function __construct()
    {
        $this->postDAO = new PostDAO();
        $this->commentaireDAO = new CommentaireDAO();
        $this->projetDAO = new ProjetDAO();
    }

    /** GET /posts : liste filtrable */
    public function index(): void
    {
        $this->requireAuth();

        $filters = [
            'q'      => $this->query('q'),
            'projet' => $this->query('projet'),
            'sort'   => $this->query('sort', 'recent'),
        ];

        $projetId = ctype_digit($filters['projet']) ? (int) $filters['projet'] : null;
        $projetActif = $projetId !== null ? $this->projetDAO->findById($projetId) : null;

        $this->render('posts/index', [
            'title'       => $projetActif ? 'Posts · ' . $projetActif->getTitre() : 'Tous les posts',
            'posts'       => $this->postDAO->search(
                keyword: $filters['q'],
                projetId: $projetId,
                sort: $filters['sort'],
            ),
            'projets'     => $this->projetDAO->findAll(),
            'projetActif' => $projetActif,
            'filters'     => $filters,
        ]);
    }

    /** GET /posts/{id} */
    public function show(string $id): void
    {
        $this->requireAuth();
        $post = $this->findPostOr404($id);

        $this->render('posts/show', [
            'title'        => $post->getTitre(),
            'post'         => $post,
            'commentaires' => $this->commentaireDAO->findByPost($post->getId()),
            'canEdit'      => $post->isEditableBy(Auth::id(), Auth::role()),
        ]);
    }

    /** GET /posts/create */
    public function create(): void
    {
        $this->requireAuth();

        // Projet pré-sélectionné : ?projet=ID (depuis la liste filtrée) sinon le projet de l'utilisateur
        $projet = $this->query('projet');
        $post = (new Post())->setProjetId(ctype_digit($projet) ? (int) $projet : Auth::projetId());

        $this->renderForm($post, '/posts');
    }

    /** POST /posts */
    public function store(): void
    {
        $this->requireAuth();
        $this->verifyCsrf();

        $post = $this->fillFromRequest(new Post())->setUserId(Auth::id());
        $errors = $this->validate($post);

        if ($errors !== []) {
            http_response_code(422);
            $this->renderForm($post, '/posts', $errors);
            return;
        }

        $post = $this->postDAO->save($post);
        Session::flash('success', 'Votre post a bien été publié.');
        $this->redirect('/posts/' . $post->getId());
    }

    /** GET /posts/{id}/edit */
    public function edit(string $id): void
    {
        $this->requireAuth();
        $post = $this->findEditablePost($id);
        $this->renderForm($post, '/posts/' . $post->getId() . '/update');
    }

    /** POST /posts/{id}/update */
    public function update(string $id): void
    {
        $this->requireAuth();
        $this->verifyCsrf();

        $post = $this->fillFromRequest($this->findEditablePost($id));
        $errors = $this->validate($post);

        if ($errors !== []) {
            http_response_code(422);
            $this->renderForm($post, '/posts/' . $post->getId() . '/update', $errors);
            return;
        }

        $this->postDAO->save($post);
        Session::flash('success', 'Post mis à jour.');
        $this->redirect('/posts/' . $post->getId());
    }

    /** POST /posts/{id}/delete */
    public function destroy(string $id): void
    {
        $this->requireAuth();
        $this->verifyCsrf();

        $post = $this->findEditablePost($id);
        $this->postDAO->delete($post->getId());

        Session::flash('success', 'Post supprimé.');
        $this->redirect('/posts');
    }

    // ------------------------------------------------------------------

    private function findPostOr404(string $id): Post
    {
        $post = ctype_digit($id) ? $this->postDAO->findById((int) $id) : null;

        return $post ?? $this->abort(404, "Ce post n'existe pas ou a été supprimé.");
    }

    private function findEditablePost(string $id): Post
    {
        $post = $this->findPostOr404($id);
        if (!$post->isEditableBy(Auth::id(), Auth::role())) {
            $this->abort(403, 'Vous ne pouvez modifier que vos propres posts.');
        }

        return $post;
    }

    private function fillFromRequest(Post $post): Post
    {
        $projet = $this->input('projet');

        return $post
            ->setTitre($this->input('titre'))
            ->setDescription($this->input('description'))
            ->setProjetId(ctype_digit($projet) ? (int) $projet : null);
    }

    /** @return array<string, string> */
    private function validate(Post $post): array
    {
        $errors = [];
        $titreLength = mb_strlen($post->getTitre());

        if ($titreLength < 3 || $titreLength > Post::TITRE_MAX) {
            $errors['titre'] = 'Le titre doit contenir entre 3 et ' . Post::TITRE_MAX . ' caractères.';
        }
        if (mb_strlen((string) $post->getDescription()) > Post::DESCRIPTION_MAX) {
            $errors['description'] = 'La description est limitée à ' . Post::DESCRIPTION_MAX . ' caractères.';
        }
        if ($post->getProjetId() === null) {
            $errors['projet'] = 'Choisissez le projet auquel rattacher ce post.';
        } elseif ($this->projetDAO->findById($post->getProjetId()) === null) {
            $errors['projet'] = 'Projet inconnu.';
        }

        return $errors;
    }

    private function renderForm(Post $post, string $action, array $errors = []): void
    {
        $this->render('posts/form', [
            'title'  => $post->getId() === null ? 'Nouveau post' : 'Modifier le post',
            'post'   => $post,
            'action'  => $action,
            'errors'  => $errors,
            'projets' => $this->projetDAO->findAll(),
        ]);
    }
}
