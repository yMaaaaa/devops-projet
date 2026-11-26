<?php
require_once __DIR__ . '/Controller.php';

class UserController extends Controller {

    /**
     * Connexion avec l'identifiant nom.prenom et le mot de passe.
     * URL : index.php?controller=user&action=login
     */
    public function login(): void {
        if ($this->getUtilisateurConnecte() !== null) {
            $this->redirection('index.php?controller=home&action=feed');
        }

        $erreurs = [];
        $identifiant = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!$this->jetonCsrfValide($_POST['csrf_token'] ?? '')) {
                $this->erreur(403, "Requête invalide, veuillez recharger la page.");
                return;
            }

            $identifiant = trim((string) ($_POST['identifiant'] ?? ''));
            $mdp         = (string) ($_POST['mdp'] ?? '');

            $user = $this->verifierIdentifiants($identifiant, $mdp);

            if ($user !== null) {
                $this->connecter($user);
                $this->redirection('index.php?controller=home&action=feed');
            }

            // Même message dans tous les cas : on ne dit pas si c'est l'identifiant ou le mot de passe
            $erreurs[] = "Identifiant ou mot de passe incorrect.";
        }

        $this->render('login', [
            'erreurs'     => $erreurs,
            'identifiant' => $identifiant,
        ]);
    }

    /**
     * Création d'un compte. Le rôle est toujours "Utilisateur" :
     * on ne laisse jamais l'utilisateur choisir son rôle lui-même.
     * URL : index.php?controller=user&action=register
     */
    public function register(): void {
        if ($this->getUtilisateurConnecte() !== null) {
            $this->redirection('index.php?controller=home&action=feed');
        }

        $erreurs = [];
        $valeurs = ['nom' => '', 'prenom' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!$this->jetonCsrfValide($_POST['csrf_token'] ?? '')) {
                $this->erreur(403, "Requête invalide, veuillez recharger la page.");
                return;
            }

            $valeurs['nom']    = trim((string) ($_POST['nom'] ?? ''));
            $valeurs['prenom'] = trim((string) ($_POST['prenom'] ?? ''));
            $valeurs['email']  = trim((string) ($_POST['email'] ?? ''));
            $mdp               = (string) ($_POST['mdp'] ?? '');
            $mdpConfirmation   = (string) ($_POST['mdp_confirmation'] ?? '');

            $user = $this->creerCompte($valeurs, $mdp, $mdpConfirmation, Role::UTILISATEUR, $erreurs);
            if ($user !== null) {
                $this->connecter($user);
                $this->redirection('index.php?controller=home&action=feed');
            }
        }

        $this->render('register', [
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
        ]);
    }

    /**
     * Déconnexion (uniquement en POST avec le jeton CSRF,
     * pour qu'un lien piégé ne puisse pas déconnecter l'utilisateur).
     * URL : index.php?controller=user&action=logout
     */
    public function logout(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->jetonCsrfValide($_POST['csrf_token'] ?? '')) {
            $this->redirection('index.php');
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 3600,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'],
            ]);
        }
        session_destroy();

        $this->redirection('index.php');
    }
}