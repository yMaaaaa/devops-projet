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
        $fichierEnv = __DIR__ . '/../.env';
        $env = is_readable($fichierEnv) ? parse_ini_file($fichierEnv) : false;

        if ($env === false) {
            throw new RuntimeException("Impossible de lire le fichier de configuration .env");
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