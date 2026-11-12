<?php
// controllers/HomeController.php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../dao/PostDAO.php';
require_once __DIR__ . '/../dao/UserDAO.php';
require_once __DIR__ . '/../dao/CommentDAO.php';

use App\Core\Controller;
use App\Dao\CommentDAO;
use App\Dao\PostDAO;
use App\Dao\UserDAO;

class HomeController extends Controller
{
    private PostDAO $postDAO;
    private UserDAO $userDAO;
    private CommentDAO $commentDAO;

    public function __construct()
    {
        $this->postDAO = new PostDAO();
        $this->userDAO = new UserDAO();
        $this->commentDAO = new CommentDAO();
    }

    // GET /
    public function index(): void
    {
        $this->render('home/index', [
            'activePage'    => 'index',
            'recentPosts'   => $this->postDAO->findRecent(3),
            'totalPosts'    => $this->postDAO->count(),
            'totalUsers'    => $this->userDAO->count(),
            'totalComments' => $this->commentDAO->count(),
        ]);
    }
}
