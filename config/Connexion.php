<?php
/**
 * Gestion de la connexion à la base de données.
 */
class Connexion {

    private static ?PDO $pdo = null;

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
        $dbname   = $env['DBNAME'] ?? 'ludik_serious';
        $user     = $env['USR'] ?? 'root';
        $password = $env['PWD'] ?? '';
        $charset  = $env['CHARSET'] ?? 'utf8mb4';

        $dsn = "mysql:host=$server;dbname=$dbname;charset=$charset";

        try {
            return new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log("Erreur de connexion à la base : " . $e->getMessage());
            throw new RuntimeException("Connexion à la base de données impossible : " . $e->getMessage());
        }
    }
}