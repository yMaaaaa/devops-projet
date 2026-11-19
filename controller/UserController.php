<?php
require_once __DIR__ . '/Controller.php';

class UserController extends Controller {

    // Hash factice utilisé quand l'identifiant n'existe pas : la vérification prend
    // alors le même temps, ce qui empêche de deviner quels comptes existent.
    private const HASH_FACTICE = '$2y$10$ORufHaVk8e2dY/Saht5FHuDgLOz/DtTLTP5CJ1H1qBpgINt9VU/j.';

    /**
     * Connexion avec l'identifiant nom.prenom et le mot de passe.
     * URL : index.php?controller=user&action=login
     */
    public function login(): void {
        if ($this->getUtilisateurConnecte() !== null) {
            $this->redirection('index.php');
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

            // L'identifiant a la forme nom.prenom
            $morceaux = explode('.', $identifiant, 2);
            $user = null;
            if (count($morceaux) === 2 && $morceaux[0] !== '' && $morceaux[1] !== '') {
                $user = $this->userDAO->findByNomPrenom($morceaux[0], $morceaux[1]);
            }

            $hash = $user?->getMdp() ?? self::HASH_FACTICE;
            $mdpCorrect = password_verify($mdp, $hash);

            if ($user !== null && $mdpCorrect) {
                // Met à jour le hash si l'algorithme par défaut de PHP a changé
                if (password_needs_rehash($user->getMdp(), PASSWORD_DEFAULT)) {
                    $user->setMdp(password_hash($mdp, PASSWORD_DEFAULT));
                    $this->userDAO->modifier($user);
                }
                $this->connecter($user);
                $this->redirection('index.php');
            }

            // Même message dans tous les cas : on ne dit pas si c'est l'identifiant ou le mot de passe
            $erreurs[] = "Identifiant ou mot de passe incorrect.";
        }

        $this->render('user/login', [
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
            $this->redirection('index.php');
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

            // Vérifications du mot de passe (avant le hash)
            if (mb_strlen($mdp) < 8) {
                $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
            } elseif (strlen($mdp) > 72) {
                $erreurs[] = "Le mot de passe est trop long (72 caractères maximum).";
            }
            if ($mdp !== $mdpConfirmation) {
                $erreurs[] = "Les deux mots de passe ne correspondent pas.";
            }

            if ($erreurs === []) {
                try {
                    // Les setters de User vérifient nom, prénom et email
                    $user = new User(
                        null,
                        $valeurs['nom'],
                        $valeurs['prenom'],
                        $valeurs['email'],
                        password_hash($mdp, PASSWORD_DEFAULT),
                        Role::UTILISATEUR,
                    );

                    if ($this->userDAO->findByNomPrenom($user->getNom(), $user->getPrenom()) !== null) {
                        $erreurs[] = "Un compte existe déjà pour ce nom et ce prénom.";
                    }
                    if ($this->userDAO->emailExiste($user->getEmail())) {
                        $erreurs[] = "Cette adresse email est déjà utilisée.";
                    }

                    if ($erreurs === []) {
                        $this->userDAO->ajouter($user);
                        $this->connecter($user);
                        $this->redirection('index.php');
                    }

                } catch (InvalidArgumentException $e) {
                    $erreurs[] = $e->getMessage();
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    // 23000 = contrainte UNIQUE (inscription en double au même moment)
                    $erreurs[] = $e->getCode() === '23000'
                        ? "Ce compte existe déjà."
                        : "Une erreur est survenue lors de la création du compte.";
                }
            }
        }

        $this->render('user/register', [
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

    // Ouvre la session de l'utilisateur
    private function connecter(User $user): void {
        session_regenerate_id(true); // nouvel id de session : évite la fixation de session
        $_SESSION['user_id'] = $user->getId();
    }
}