<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\DAO\ProjetDAO;
use App\DAO\UserDAO;
use App\Model\Enum\Role;
use App\Model\User;

class AuthController extends Controller
{
    private const NAME_MAX = 30;   // nom / prenom : VARCHAR(30)

    private UserDAO $userDAO;
    private ProjetDAO $projetDAO;

    public function __construct()
    {
        $this->userDAO = new UserDAO();
        $this->projetDAO = new ProjetDAO();
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $this->render('auth/login', ['title' => 'Connexion', 'login' => '', 'error' => null]);
    }

    /** Connexion avec l'identifiant "nom.prenom" + mot de passe. */
    public function login(): void
    {
        $this->verifyCsrf();

        $login = $this->input('login');
        $user = $this->userDAO->findByLogin($login);

        if ($user === null || !$user->checkPassword($this->input('password'))) {
            http_response_code(422);
            $this->render('auth/login', [
                'title' => 'Connexion',
                'login' => $login,
                'error' => 'Identifiant ou mot de passe incorrect.',
            ]);
            return;
        }

        Auth::login($user);
        Session::flash('success', 'Bienvenue ' . $user->getPrenom() . ' !');
        $this->redirect('/');
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $this->renderRegister([], []);
    }

    public function register(): void
    {
        $this->verifyCsrf();

        $old = [
            'nom'    => $this->input('nom'),
            'prenom' => $this->input('prenom'),
            'email'  => $this->input('email'),
            'projet' => $this->input('projet'),
        ];
        $password = $this->input('password');
        $errors = $this->validateRegistration($old, $password, $this->input('password_confirm'));

        if ($errors !== []) {
            http_response_code(422);
            $this->renderRegister($old, $errors);
            return;
        }

        $user = (new User())
            ->setNom($old['nom'])
            ->setPrenom($old['prenom'])
            ->setEmail($old['email'])
            ->setRole(Role::Utilisateur)
            ->setProjetId($old['projet'] !== '' ? (int) $old['projet'] : null)
            ->setPlainPassword($password);

        $user = $this->userDAO->save($user);

        Auth::login($user);
        Session::flash('success', 'Compte créé ! Votre identifiant de connexion est : ' . $user->getLogin());
        $this->redirect('/');
    }

    public function logout(): void
    {
        $this->verifyCsrf();
        Auth::logout();
        Session::start();
        Session::flash('info', 'Vous êtes déconnecté.');
        $this->redirect('/login');
    }

    private function renderRegister(array $old, array $errors): void
    {
        $this->render('auth/register', [
            'title'   => 'Créer un compte',
            'old'     => $old,
            'errors'  => $errors,
            'projets' => $this->projetDAO->findAll(),
        ]);
    }

    /** @return array<string, string> erreurs indexées par champ */
    private function validateRegistration(array $data, string $password, string $confirm): array
    {
        $errors = [];

        foreach (['nom' => 'Le nom', 'prenom' => 'Le prénom'] as $field => $label) {
            $length = mb_strlen($data[$field]);
            if ($length === 0 || $length > self::NAME_MAX) {
                $errors[$field] = "{$label} doit contenir entre 1 et " . self::NAME_MAX . ' caractères.';
            } elseif (str_contains($data[$field], '.')) {
                // le point sert de séparateur dans l'identifiant nom.prenom
                $errors[$field] = "{$label} ne doit pas contenir de point.";
            }
        }

        if ($errors === [] && $this->userDAO->findByNomPrenom($data['nom'], $data['prenom']) !== null) {
            $errors['nom'] = 'Un compte existe déjà pour ' . User::buildLogin($data['nom'], $data['prenom']) . '.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 100) {
            $errors['email'] = 'Adresse email invalide.';
        } elseif ($this->userDAO->emailExists($data['email'])) {
            $errors['email'] = 'Cette adresse email est déjà utilisée.';
        }

        if ($data['projet'] !== ''
            && (!ctype_digit($data['projet']) || $this->projetDAO->findById((int) $data['projet']) === null)) {
            $errors['projet'] = 'Projet inconnu.';
        }

        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif ($password !== $confirm) {
            $errors['password_confirm'] = 'Les mots de passe ne correspondent pas.';
        }

        return $errors;
    }
}
