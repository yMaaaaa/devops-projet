<?php
// dao/DAO.php
// Classe mère de tous les DAO (Data Access Object).
// Un DAO est le SEUL endroit où l'on écrit du SQL : il transforme les lignes
// de la base en objets du modèle (User, Post…) et inversement.

declare(strict_types=1);

namespace App\Dao;

use App\Core\Database;
use App\Core\MemoryPDO;

require_once __DIR__ . '/../core/Database.php';

abstract class DAO
{
    protected \PDO|MemoryPDO $db;

    /**
     * On peut injecter une connexion (utile pour les tests),
     * sinon on récupère la connexion partagée de l'application.
     */
    public function __construct(\PDO|MemoryPDO|null $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }

    /**
     * Exécute un SELECT COUNT(*) simple et renvoie le nombre.
     */
    protected function countRows(string $table): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
    }
}
