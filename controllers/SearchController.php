<?php
// controllers/SearchController.php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../dao/PostDAO.php';

use App\Core\Controller;
use App\Dao\PostDAO;

class SearchController extends Controller
{
    private PostDAO $postDAO;

    public function __construct()
    {
        $this->postDAO = new PostDAO();
    }

    // GET /search?q=...
    public function index(): void
    {
        $query = trim((string) ($_GET['q'] ?? ''));
        $results = $query !== '' ? $this->postDAO->search($query) : $this->postDAO->findRecent(8);

        $this->render('search/index', [
            'activePage' => 'search',
            'query'      => $query,
            'results'    => $results,
        ]);
    }
}
