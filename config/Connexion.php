<?php
/**
 * Gestion de la connexion à la base de données.
 *
 * Utilisation dans un DAO :
 *   $this->pdo = Connexion::getPdo();
 *
 * La connexion n'est créée qu'une seule fois (singleton) puis réutilisée
 * par tous les DAO pendant la requête.
 */
class Connexion {

    private static ?PDO $pdo = null;

    // Empêche de faire "new Connexion()" : on passe toujours par getPdo()
    private function __construct() {}

    public static function getPdo(): PDO {
        if (self::$pdo === null) {
            self::$pdo = self::creerConnexion();
        }
        return self::$pdo;
    }

    private static function creerConnexion(): PDO {
        $fichierEnv = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';

        if (!file_exists($fichierEnv)) {
            throw new RuntimeException(
                "Fichier .env introuvable. Il doit se trouver ici : $fichierEnv "
                . "(attention sous Windows : le fichier ne doit pas s'appeler .env.txt)"
            );
        }
        // On essaie directement d'ouvrir le fichier, sans is_readable() :
        // sous Windows, is_readable() renvoie parfois false sur un lecteur réseau
        // (ex : H: au lycée) ou un dossier OneDrive alors que la lecture fonctionne.
        $contenu = @file_get_contents($fichierEnv);
        if ($contenu === false) {
            $erreur = error_get_last()['message'] ?? 'raison inconnue';
            throw new RuntimeException("Le fichier .env existe mais ne peut pas être ouvert : $erreur");
        }

        $env = parse_ini_string($contenu);
        if ($env === false) {
            $erreur = error_get_last()['message'] ?? 'format invalide';
            throw new RuntimeException("Le fichier .env est mal écrit : $erreur");
        }

        $server   = $env['SRVNAME'] ?? 'localhost';
        $dbname   = $env['DBNAME'] ?? '';
        $user     = $env['USR'] ?? 'root';
        $password = $env['PWD'] ?? '';
        $charset  = $env['CHARSET'] ?? 'utf8mb4';

        $dsn = "mysql:host=$server;dbname=$dbname;charset=$charset";

        try {
            return new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erreurs SQL -> exceptions
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // tableaux associatifs par défaut
                PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées
            ]);
        } catch (PDOException $e) {
            // Le détail (hôte, utilisateur...) va dans les logs, pas à l'écran
            error_log("Erreur de connexion à la base : " . $e->getMessage());
            throw new RuntimeException("Connexion à la base de données impossible.", 0, $e);
        }
    }
}