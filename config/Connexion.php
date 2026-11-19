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
        // Chemins possibles incluant le chemin absolu direct sur ton disque
        $cheminsPossibles = [
            'H:\1. sio2\AP\devopsprojettrue\devops-projet\.env', // Chemin absolu direct (le plus sûr)
            __DIR__ . '/../.env',                                // Depuis config/ vers la racine
            dirname(__DIR__) . '/.env',                          // Racine du projet
            getcwd() . '/.env'                                   // Répertoire courant
        ];

        $fichierEnv = null;
        foreach ($cheminsPossibles as $chemin) {
            // On vérifie si le fichier existe (file_exists est plus souple que is_readable sur certains serveurs Windows)
            if (file_exists($chemin)) {
                $fichierEnv = $chemin;
                break;
            }
        }

        if ($fichierEnv === null) {
            throw new RuntimeException("Impossible de trouver le fichier .env. Vérifie qu'il est bien à la racine de devops-projet.");
        }

        // Lecture ligne par ligne du fichier .env
        $env = [];
        $lines = file($fichierEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || str_starts_with($line, ';')) {
                continue;
            }
            if (str_contains($line, '=')) {
                list($name, $value) = explode('=', $line, 2);
                $env[trim($name)] = trim(trim($value), '"\'');
            }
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