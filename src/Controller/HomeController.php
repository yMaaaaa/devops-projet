<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\DAO\PostDAO;

class HomeController extends Controller
{
    private PostDAO $postDAO;

    public function __construct()
    {
        $this->postDAO = new PostDAO();
    }

    /** Les chiffres et la liste des projets sont dans la barre verticale (App\Core\NavBar). */
    public function index(): void
    {
        $this->requireAuth();

        $this->render('home/index', [
            'title'       => 'Accueil',
            'latestPosts' => $this->postDAO->search(sort: 'recent', limit: 10),
        ]);
    }
}
