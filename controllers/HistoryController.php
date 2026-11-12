<?php
// controllers/HistoryController.php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../dao/HistoryDAO.php';

use App\Core\Controller;
use App\Dao\HistoryDAO;

class HistoryController extends Controller
{
    private HistoryDAO $historyDAO;

    public function __construct()
    {
        $this->historyDAO = new HistoryDAO();
    }

    // GET /history
    public function index(): void
    {
        $this->requireLogin();

        $this->render('history/index', [
            'activePage' => 'history',
            'timeline'   => $this->historyDAO->findLatest(20),
        ]);
    }
}
