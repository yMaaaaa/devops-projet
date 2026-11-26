<?php
require_once __DIR__ . '/../dao/UserDAO.php';

/**
 * Classe mère de tous les contrôleurs.
 * Regroupe ce qui sert partout : session, utilisateur connecté,
 * protection CSRF, affichage des vues, redirections et erreurs.
 */
abstract class Controller {

    protected UserDAO $userDAO;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            // Cookie de session protégé : pas lisible en JavaScript, pas envoyé depuis un autre site
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            ]);
            session_start();
        }
        $this->userDAO = new UserDAO();
    }

    /**
     * Renvoie l'utilisateur connecté, ou null.
     * L'id de l'utilisateur est stocké dans $_SESSION['user_id'] à la connexion.
     */
    protected function getUtilisateurConnecte(): ?User {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        return $this->userDAO->findById((int) $_SESSION['user_id']);
    }

    /**
     * Affiche une vue du dossier view/ en lui passant des variables.
     * Exemple : $this->render('createPost', ['erreurs' => $erreurs]);
     * Toutes les vues reçoivent aussi $utilisateurConnecte et $csrfToken.
     */
    protected function render(string $vue, array $donnees = []): void {
        $donnees['utilisateurConnecte'] = $this->getUtilisateurConnecte();
        $donnees['csrfToken']           = $this->getJetonCsrf();
        extract($donnees);
        require __DIR__ . '/../view/' . $vue . '.php';
    }

    protected function getJetonCsrf(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function jetonCsrfValide(mixed $jeton): bool {
        return is_string($jeton)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $jeton);
    }

    // Hash factice utilisé quand l'identifiant n'existe pas : la vérification prend
    // alors le même temps, ce qui empêche de deviner quels comptes existent.
    private const HASH_FACTICE = '$2y$10$ORufHaVk8e2dY/Saht5FHuDgLOz/DtTLTP5CJ1H1qBpgINt9VU/j.';

    /**
     * Vérifie un identifiant (nom.prenom) et un mot de passe.
     * Renvoie l'utilisateur si tout est correct, sinon null.
     * Utilisé par la connexion classique et par la connexion administrateur.
     */
    protected function verifierIdentifiants(string $identifiant, string $mdp): ?User {
        // L'identifiant a la forme nom.prenom
        $morceaux = explode('.', $identifiant, 2);
        $user = null;
        if (count($morceaux) === 2 && $morceaux[0] !== '' && $morceaux[1] !== '') {
            $user = $this->userDAO->findByNomAndPrenom($morceaux[0], $morceaux[1]);
        }

        $hash = $user?->getMdp() ?? self::HASH_FACTICE;
        $mdpCorrect = password_verify($mdp, $hash);

        if ($user === null || !$mdpCorrect) {
            return null;
        }

        // Met à jour le hash si l'algorithme par défaut de PHP a changé
        if (password_needs_rehash($user->getMdp(), PASSWORD_DEFAULT)) {
            $user->setMdp(password_hash($mdp, PASSWORD_DEFAULT));
            $this->userDAO->modifier($user);
        }
        return $user;
    }

    /**
     * Vérifie les données d'un nouveau compte puis l'enregistre en base.
     * Renvoie le User créé, ou null si $erreurs a été rempli.
     * Utilisé par l'inscription (rôle Utilisateur) et par le panneau administrateur.
     */
    protected function creerCompte(array $valeurs, string $mdp, string $mdpConfirmation, Role $role, array &$erreurs): ?User {
        // Vérifications du mot de passe (avant le hash)
        if (mb_strlen($mdp) < 8) {
            $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
        } elseif (strlen($mdp) > 72) {
            $erreurs[] = "Le mot de passe est trop long (72 caractères maximum).";
        }
        if ($mdp !== $mdpConfirmation) {
            $erreurs[] = "Les deux mots de passe ne correspondent pas.";
        }
        if ($erreurs !== []) {
            return null;
        }

        try {
            // Les setters de User vérifient nom, prénom et email
            $user = new User(
                null,
                $valeurs['nom'],
                $valeurs['prenom'],
                $valeurs['email'],
                password_hash($mdp, PASSWORD_DEFAULT),
                $role,
            );

            if ($this->userDAO->findByNomAndPrenom($user->getNom(), $user->getPrenom()) !== null) {
                $erreurs[] = "Un compte existe déjà pour ce nom et ce prénom.";
            }
            if ($this->userDAO->emailExiste($user->getEmail())) {
                $erreurs[] = "Cette adresse email est déjà utilisée.";
            }

            if ($erreurs === []) {
                $this->userDAO->ajouter($user);
                return $user;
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
        return null;
    }

    // Ouvre la session de l'utilisateur
    protected function connecter(User $user): void {
        session_regenerate_id(true); // nouvel id de session : évite la fixation de session
        $_SESSION['user_id'] = $user->getId();
    }

    protected function redirection(string $url): never {
        header('Location: ' . $url);
        exit;
    }

    protected function erreur(int $code, string $message): void {
        http_response_code($code);
        echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    }
}
