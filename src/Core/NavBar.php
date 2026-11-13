<?php

declare(strict_types=1);

namespace App\Core;

use App\DAO\PostDAO;
use App\DAO\ProjetDAO;
use App\DAO\UserDAO;
use Throwable;

/**
 * Prépare les données de la barre de navigation verticale (views/partials/navBar.php),
 * affichée sur toutes les pages quand un utilisateur est connecté.
 * Les vues ne requêtent jamais la base : c'est ici, via les DAO, que les données sont lues.
 */
final class NavBar
{
    /**
     * @return array{
     *     stats: array<string,int>,
     *     projets: list<\App\Model\Projet>,
     *     postsParProjet: array<int,int>,
     *     currentPath: string,
     *     currentProjet: ?int
     * }|null  null si personne n'est connecté ou si la base est indisponible
     */
    public static function data(): ?array
    {
        if (!Auth::check()) {
            return null;
        }

        try {
            $postDAO = new PostDAO();
            $projetDAO = new ProjetDAO();

            return [
                'stats' => [
                    'Posts'        => $postDAO->count(),
                    'Utilisateurs' => (new UserDAO())->count(),
                    'Projets'      => $projetDAO->count(),
                ],
                'projets'        => $projetDAO->findAll(),
                'postsParProjet' => $postDAO->countByProjet(),
                'currentPath'    => self::currentPath(),
                'currentProjet'  => isset($_GET['projet']) && is_string($_GET['projet']) && ctype_digit($_GET['projet'])
                    ? (int) $_GET['projet']
                    : null,
            ];
        } catch (Throwable) {
            return null; // la page s'affiche quand même, sans la barre
        }
    }

    /** Chemin de la page courante, sans APP_BASE_PATH (sert à surligner le lien actif). */
    private static function currentPath(): string
    {
        $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $base = rtrim((string) Env::get('APP_BASE_PATH', ''), '/');
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }

        return '/' . trim($path, '/');
    }
}
