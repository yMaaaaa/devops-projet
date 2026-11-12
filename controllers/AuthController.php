<?php
// controllers/AuthController.php
// Connexion / déconnexion.

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../dao/UserDAO.php';

use App\Core\Controller;
use App\Core\Session;
use App\Dao\UserDAO;

class AuthController extends Controller
{
    private UserDAO $userDAO;

    public function __construct()
    {
        $this->userDAO = new UserDAO();
    }

    // GET /login
    public function showLogin(): void
    {
        if (isLoggedIn()) {
            $this->redirect('/');
        }

        $this->render('auth/login', ['error' => '']);
    }

    // POST /login
    public function login(): void
    {
        $this->verifyCsrf();

        if (isLoggedIn()) {
            $this->redirect('/');
        }

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->render('auth/login', ['error' => 'Veuillez renseigner un identifiant et un mot de passe.']);
            return;
        }

        $user = $this->userDAO->findByUsername($username);

        if ($user === null || !$user->verifyPassword($password)) {
            $this->render('auth/login', ['error' => 'Identifiants incorrects.']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'       => $user->getId(),
            'username' => $user->getUsername(),
            'email'    => $user->getEmail(),
        ];

        $this->redirect('/');
    }

    // GET /logout
    public function logout(): void
    {
        Session::destroy();
        $this->redirect('/');
    }
}
