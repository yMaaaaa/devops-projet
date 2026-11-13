<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\DAO\PostDAO;
use App\DAO\ProjetDAO;
use App\DAO\UserDAO;

class ProjetController extends Controller
{
    private ProjetDAO $projetDAO;
    private UserDAO $userDAO;
    private PostDAO $postDAO;

    public function __construct()
    {
        $this->projetDAO = new ProjetDAO();
        $this->userDAO = new UserDAO();
        $this->postDAO = new PostDAO();
    }

    /** GET /projets */
    public function index(): void
    {
        $this->requireAuth();

        $this->render('projets/index', [
            'title'   => 'Projets',
            'projets' => $this->projetDAO->findAll(),
        ]);
    }

    /** GET /projets/{id} : membres et posts du projet */
    public function show(string $id): void
    {
        $this->requireAuth();

        $projet = ctype_digit($id) ? $this->projetDAO->findById((int) $id) : null;
        if ($projet === null) {
            $this->abort(404, "Ce projet n'existe pas.");
        }

        $this->render('projets/show', [
            'title'   => $projet->getTitre(),
            'projet'  => $projet,
            'membres' => $this->userDAO->findByProjet($projet->getId()),
            'posts'   => $this->postDAO->search(projetId: $projet->getId()),
        ]);
    }
}
