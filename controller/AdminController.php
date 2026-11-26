<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../dao/ProjetDAO.php';

/**
 * Espace administrateur.
 * Seuls les utilisateurs ayant le rôle "Administrateur" peuvent accéder au panneau :
 * la vérification est faite côté serveur dans chaque action (exigerAdmin).
 */
class AdminController extends Controller {

    /**
     * Connexion administrateur (view/loginAdmin.php).
     * URL : index.php?controller=admin&action=login
     */
    public function login(): void {
        if ($this->estAdmin($this->getUtilisateurConnecte())) {
            $this->redirection('index.php?controller=admin&action=panel');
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

            if ($this->estAdmin($user)) {
                $this->connecter($user);
                $this->redirection('index.php?controller=admin&action=panel');
            }

            // Même message que le compte n'existe pas, que le mot de passe soit faux
            // ou que le compte ne soit pas administrateur
            $erreurs[] = "Identifiants incorrects ou compte non administrateur.";
        }

        $this->render('loginAdmin', [
            'erreurs'     => $erreurs,
            'identifiant' => $identifiant,
        ]);
    }

    /**
     * Panneau administrateur (view/adminPanel.php).
     * URL : index.php?controller=admin&action=panel
     */
    public function panel(): void {
        $this->exigerAdmin();
        $this->afficherPanel();
    }

    /**
     * Traite le formulaire "Création de compte" du panneau.
     * URL : index.php?controller=admin&action=createUser (POST)
     */
    public function createUser(): void {
        $this->exigerAdmin();
        if (!$this->requetePostValide()) {
            return;
        }

        $erreurs = [];
        $valeurs = [
            'nom'    => trim((string) ($_POST['nom'] ?? '')),
            'prenom' => trim((string) ($_POST['prenom'] ?? '')),
            'email'  => trim((string) ($_POST['email'] ?? '')),
            'role'   => (string) ($_POST['role'] ?? ''),
        ];
        $mdp             = (string) ($_POST['mdp'] ?? '');
        $mdpConfirmation = (string) ($_POST['mdp_confirmation'] ?? '');

        $role = Role::tryFrom($valeurs['role']);
        if ($role === null) {
            $erreurs[] = "Rôle inconnu.";
        } else {
            $user = $this->creerCompte($valeurs, $mdp, $mdpConfirmation, $role, $erreurs);
            if ($user !== null) {
                $_SESSION['admin_message'] = "Le compte " . $user->getIdentifiant()
                    . " (" . $user->getRole()->value . ") a bien été créé.";
                $this->redirection('index.php?controller=admin&action=panel');
            }
        }

        $this->afficherPanel([
            'formulaireOuvert' => 'compte',
            'erreursCompte'    => $erreurs,
            'valeursCompte'    => $valeurs,
        ]);
    }

    /**
     * Traite le formulaire "Création de projet" du panneau.
     * URL : index.php?controller=admin&action=createProjet (POST)
     */
    public function createProjet(): void {
        $this->exigerAdmin();
        if (!$this->requetePostValide()) {
            return;
        }

        $erreurs = [];
        $valeurs = ['titre' => trim((string) ($_POST['titre'] ?? ''))];

        try {
            $projet = new Projet($valeurs['titre']);   // le setter vérifie le titre
            $projetDAO = new ProjetDAO();

            if ($projetDAO->titreExiste($projet->getTitre())) {
                $erreurs[] = "Un projet porte déjà ce titre.";
            } else {
                $projetDAO->ajouter($projet);
                $_SESSION['admin_message'] = "Le projet « " . $projet->getTitre() . " » a bien été créé.";
                $this->redirection('index.php?controller=admin&action=panel');
            }

        } catch (InvalidArgumentException $e) {
            $erreurs[] = $e->getMessage();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erreurs[] = "Une erreur est survenue lors de la création du projet.";
        }

        $this->afficherPanel([
            'formulaireOuvert' => 'projet',
            'erreursProjet'    => $erreurs,
            'valeursProjet'    => $valeurs,
        ]);
    }

    // ------------------------------------------------------------------

    private function estAdmin(?User $user): bool {
        return $user !== null && $user->getRole() === Role::ADMINISTRATEUR;
    }

    /**
     * Bloque l'accès si l'utilisateur connecté n'est pas administrateur.
     * Pas connecté -> page de connexion admin ; connecté sans le rôle -> 403.
     */
    private function exigerAdmin(): User {
        $user = $this->getUtilisateurConnecte();
        if ($user === null) {
            $this->redirection('index.php?controller=admin&action=login');
        }
        if (!$this->estAdmin($user)) {
            $this->erreur(403, "Accès réservé aux administrateurs.");
            exit;
        }
        return $user;
    }

    // Les formulaires du panneau ne s'envoient qu'en POST avec le jeton CSRF
    private function requetePostValide(): bool {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirection('index.php?controller=admin&action=panel');
        }
        if (!$this->jetonCsrfValide($_POST['csrf_token'] ?? '')) {
            $this->erreur(403, "Requête invalide, veuillez recharger la page.");
            return false;
        }
        return true;
    }

    private function afficherPanel(array $donnees = []): void {
        // Message de succès affiché une seule fois (après une redirection)
        $message = $_SESSION['admin_message'] ?? null;
        unset($_SESSION['admin_message']);

        $this->render('adminPanel', $donnees + [
            'message'          => $message,
            'formulaireOuvert' => null,   // 'compte', 'projet' ou null (tout caché)
            'roles'            => Role::cases(),
            'erreursCompte'    => [],
            'valeursCompte'    => ['nom' => '', 'prenom' => '', 'email' => '', 'role' => Role::UTILISATEUR->value],
            'erreursProjet'    => [],
            'valeursProjet'    => ['titre' => ''],
        ]);
    }
}
