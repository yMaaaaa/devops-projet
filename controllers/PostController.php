<?php
// controllers/PostController.php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../dao/PostDAO.php';
require_once __DIR__ . '/../dao/CommentDAO.php';

use App\Core\Controller;
use App\Dao\CommentDAO;
use App\Dao\PostDAO;
use App\Models\Post;

class PostController extends Controller
{
    private PostDAO $postDAO;
    private CommentDAO $commentDAO;

    public function __construct()
    {
        $this->postDAO = new PostDAO();
        $this->commentDAO = new CommentDAO();
    }

    // GET /posts
    public function index(): void
    {
        $this->requireLogin();
        $this->showList();
    }

    // POST /posts
    public function store(): void
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $title = trim((string) ($_POST['title'] ?? ''));
        $content = trim((string) ($_POST['content'] ?? ''));

        if ($title === '' || $content === '') {
            $this->showList('Le titre et le contenu sont obligatoires.', $title, $content);
            return;
        }

        $this->postDAO->insert(new Post($this->currentUserId(), $title, $content));
        $this->redirect('/posts');
    }

    /**
     * Prépare la liste des posts (avec leurs commentaires) et affiche la vue.
     */
    private function showList(string $error = '', string $title = '', string $content = ''): void
    {
        $posts = $this->postDAO->findRecent(15);
        foreach ($posts as $post) {
            $post->setComments($this->commentDAO->findByPost((int) $post->getId()));
        }

        $this->render('posts/index', [
            'activePage' => 'posts',
            'posts'      => $posts,
            'error'      => $error,
            'oldTitle'   => $title,
            'oldContent' => $content,
        ]);
    }
}
