<?php
// controllers/ProfileController.php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../dao/UserDAO.php';

use App\Core\Controller;
use App\Dao\UserDAO;
use App\Models\User;

class ProfileController extends Controller
{
    private UserDAO $userDAO;

    public function __construct()
    {
        $this->userDAO = new UserDAO();
    }

    // GET /profile
    public function edit(): void
    {
        $this->requireLogin();

        $this->render('profile/edit', [
            'activePage' => 'profile',
            'user'       => $this->loadCurrentUser(),
            'success'    => $this->pullFlash('success'),
        ]);
    }

    // POST /profile
    public function update(): void
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $user = $this->loadCurrentUser();

        $bio = trim((string) ($_POST['bio'] ?? ''));
        $website = trim((string) ($_POST['website'] ?? ''));
        $website = (string) filter_var($website, FILTER_SANITIZE_URL);

        // On n'accepte que des liens http(s) valides (bloque javascript:...)
        $scheme = strtolower((string) parse_url($website, PHP_URL_SCHEME));
        if ($website !== '' && (!filter_var($website, FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true))) {
            $website = '';
        }

        $user->setBio($bio);
        $user->setWebsite($website);
        $this->userDAO->updateProfile($user);

        $this->setFlash('success', 'Profil mis à jour.');
        $this->redirect('/profile');
    }

    private function loadCurrentUser(): User
    {
        $user = $this->userDAO->findById($this->currentUserId());

        // Utilisateur supprimé entre-temps : on le déconnecte
        if ($user === null) {
            unset($_SESSION['user']);
            $this->redirect('/login');
        }

        return $user;
    }
}
