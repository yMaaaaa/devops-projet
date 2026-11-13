<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\DAO\ProjetDAO;
use App\DAO\UserDAO;
use App\Model\User;

/**
 * Page "Mon profil" : consultation et modification du compte connecté.
 * - Tout le monde peut modifier son email et son mot de passe.
 * - Le gérant peut en plus modifier son nom, son prénom et son projet.
 */
class ProfilController extends Controller
{
    private const NAME_MAX = 30;
    private const EMAIL_MAX = 100;

    private UserDAO $userDAO;
    private ProjetDAO $projetDAO;

    public function __construct()
    {
        $this->userDAO = new UserDAO();
        $this->projetDAO = new ProjetDAO();
    }

    /** GET /profil */
    public function show(): void
    {
        $this->renderProfil($this->currentUser());
    }

    /** POST /profil : informations du compte */
    public function update(): void
    {
        $this->verifyCsrf();
        $user = $this->currentUser();
        $isGerant = $user->getRole()->canModerate();

        $data = ['email' => $this->input('email')];
        if ($isGerant) {
            $data += [
                'nom'    => $this->input('nom'),
                'prenom' => $this->input('prenom'),
                'projet' => $this->input('projet'),
            ];
        }

        $errors = $this->validateInfos($user, $data, $isGerant);
        if ($errors !== []) {
            http_response_code(422);
            $this->renderProfil($user, ['infos' => $errors], $data);
            return;
        }

        $user->setEmail($data['email']);
        if ($isGerant) {
            $user->setNom($data['nom'])
                ->setPrenom($data['prenom'])
                ->setProjetId($data['projet'] !== '' ? (int) $data['projet'] : null);
        }

        $user = $this->userDAO->save($user);
        Auth::login($user); // rafraîchit le nom / projet stockés en session

        Session::flash('success', 'Profil mis à jour.'
            . ($isGerant ? ' Votre identifiant de connexion est : ' . $user->getLogin() : ''));
        $this->redirect('/profil');
    }

    /** POST /profil/password : changement du mot de passe */
    public function updatePassword(): void
    {
        $this->verifyCsrf();
        $user = $this->currentUser();

        $current = $this->input('current_password');
        $new = $this->input('password');
        $errors = [];

        if (!$user->checkPassword($current)) {
            $errors['current_password'] = 'Mot de passe actuel incorrect.';
        }
        if (mb_strlen($new) < 8) {
            $errors['password'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        } elseif ($new !== $this->input('password_confirm')) {
            $errors['password_confirm'] = 'Les mots de passe ne correspondent pas.';
        }

        if ($errors !== []) {
            http_response_code(422);
            $this->renderProfil($user, ['password' => $errors]);
            return;
        }

        $this->userDAO->save($user->setPlainPassword($new));
        Session::flash('success', 'Mot de passe modifié.');
        $this->redirect('/profil');
    }

    // ------------------------------------------------------------------

    private function currentUser(): User
    {
        $this->requireAuth();
        $user = $this->userDAO->findById(Auth::id());

        if ($user === null) {           // compte supprimé entre-temps
            Auth::logout();
            Session::start();
            Session::flash('warning', "Votre compte n'existe plus.");
            $this->redirect('/login');
        }

        return $user;
    }

    /** @return array<string, string> */
    private function validateInfos(User $user, array $data, bool $isGerant): array
    {
        $errors = [];

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > self::EMAIL_MAX) {
            $errors['email'] = 'Adresse email invalide.';
        } elseif ($this->userDAO->emailExists($data['email'], $user->getId())) {
            $errors['email'] = 'Cette adresse email est déjà utilisée.';
        }

        if (!$isGerant) {
            return $errors;
        }

        foreach (['nom' => 'Le nom', 'prenom' => 'Le prénom'] as $field => $label) {
            $length = mb_strlen($data[$field]);
            if ($length === 0 || $length > self::NAME_MAX) {
                $errors[$field] = "{$label} doit contenir entre 1 et " . self::NAME_MAX . ' caractères.';
            } elseif (str_contains($data[$field], '.')) {
                $errors[$field] = "{$label} ne doit pas contenir de point.";
            }
        }

        if (!isset($errors['nom']) && !isset($errors['prenom'])) {
            $existing = $this->userDAO->findByNomPrenom($data['nom'], $data['prenom']);
            if ($existing !== null && $existing->getId() !== $user->getId()) {
                $errors['nom'] = 'Un compte existe déjà pour ' . User::buildLogin($data['nom'], $data['prenom']) . '.';
            }
        }

        if ($data['projet'] !== ''
            && (!ctype_digit($data['projet']) || $this->projetDAO->findById((int) $data['projet']) === null)) {
            $errors['projet'] = 'Projet inconnu.';
        }

        return $errors;
    }

    /**
     * @param array{infos?: array<string,string>, password?: array<string,string>} $errors
     * @param array<string,string> $old valeurs saisies à réafficher
     */
    private function renderProfil(User $user, array $errors = [], array $old = []): void
    {
        $this->render('profil/show', [
            'title'    => 'Mon profil',
            'user'     => $user,
            'isGerant' => $user->getRole()->canModerate(),
            'projets'  => $this->projetDAO->findAll(),
            'errors'   => $errors,
            'old'      => $old + [
                'nom'    => $user->getNom(),
                'prenom' => $user->getPrenom(),
                'email'  => $user->getEmail(),
                'projet' => (string) $user->getProjetId(),
            ],
        ]);
    }
}
