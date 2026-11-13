<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\DAO\CommentaireDAO;
use App\DAO\PostDAO;
use App\Model\Commentaire;

class CommentaireController extends Controller
{
    private CommentaireDAO $commentaireDAO;
    private PostDAO $postDAO;

    public function __construct()
    {
        $this->commentaireDAO = new CommentaireDAO();
        $this->postDAO = new PostDAO();
    }

    /** POST /posts/{id}/commentaires */
    public function store(string $id): void
    {
        $this->requireAuth();
        $this->verifyCsrf();

        $post = ctype_digit($id) ? $this->postDAO->findById((int) $id) : null;
        if ($post === null) {
            $this->abort(404, "Ce post n'existe pas.");
        }

        $contenu = $this->input('contenu');
        if ($contenu === '' || mb_strlen($contenu) > Commentaire::CONTENU_MAX) {
            Session::flash('error', 'Le commentaire doit contenir entre 1 et ' . Commentaire::CONTENU_MAX . ' caractères.');
            $this->redirect('/posts/' . $post->getId() . '#commentaires');
        }

        $this->commentaireDAO->save(
            (new Commentaire())
                ->setPostId($post->getId())
                ->setUserId(Auth::id())
                ->setContenu($contenu),
        );

        $this->redirect('/posts/' . $post->getId() . '#commentaires');
    }

    /** POST /commentaires/{id}/delete */
    public function destroy(string $id): void
    {
        $this->requireAuth();
        $this->verifyCsrf();

        $commentaire = ctype_digit($id) ? $this->commentaireDAO->findById((int) $id) : null;
        if ($commentaire === null) {
            $this->abort(404, "Ce commentaire n'existe pas.");
        }
        if (!$commentaire->isDeletableBy(Auth::id(), Auth::role())) {
            $this->abort(403, 'Vous ne pouvez supprimer que vos propres commentaires.');
        }

        $this->commentaireDAO->delete($commentaire->getId());
        Session::flash('success', 'Commentaire supprimé.');
        $this->redirect('/posts/' . $commentaire->getPostId() . '#commentaires');
    }
}
