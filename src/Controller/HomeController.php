<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\DAO\PostDAO;
use App\DAO\ProjetDAO;
use App\DAO\UserDAO;

class HomeController extends Controller
{
    private PostDAO $postDAO;
    private ProjetDAO $projetDAO;
    private UserDAO $userDAO;

    public function __construct()
    {
        $this->postDAO = new PostDAO();
        $this->projetDAO = new ProjetDAO();
        $this->userDAO = new UserDAO();
    }

    public function index(): void
    {
        $this->requireAuth();

        $this->render('home/index', [
            'title'       => 'Accueil',
            'stats'       => [
                'Posts'        => $this->postDAO->count(),
                'Utilisateurs' => $this->userDAO->count(),
                'Projets'      => $this->projetDAO->count(),
            ],
            'latestPosts' => $this->postDAO->search(sort: 'recent', limit: 6),
            'projets'     => $this->projetDAO->findAll(),
            'postsParProjet' => $this->postDAO->countByProjet(),
        ]);
    }
}
