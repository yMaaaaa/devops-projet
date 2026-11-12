<?php
// controllers/ErrorController.php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../core/Controller.php';

use App\Core\Controller;

class ErrorController extends Controller
{
    // Aucune route trouvée
    public function notFound(): void
    {
        $this->render('errors/404', ['activePage' => '']);
    }
}
