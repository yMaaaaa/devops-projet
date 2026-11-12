<?php
// dao/HistoryDAO.php
// Fil d'activité : posts et commentaires mélangés, du plus récent au plus ancien.

declare(strict_types=1);

namespace App\Dao;

use App\Models\HistoryEntry;

require_once __DIR__ . '/DAO.php';
require_once __DIR__ . '/../models/HistoryEntry.php';

class HistoryDAO extends DAO
{
    /**
     * @return HistoryEntry[]
     */
    public function findLatest(int $limit = 15): array
    {
        // SQL compatible SQLite ET MySQL (pas de CONCAT, chaînes entre apostrophes)
        $reqPrepa = $this->db->prepare(
            "SELECT * FROM (
                SELECT p.id, p.created_at, p.title AS label, p.content, u.username,
                       'post' AS type, p.id AS post_id
                FROM posts p
                INNER JOIN users u ON u.id = p.user_id
                UNION ALL
                SELECT c.id, c.created_at, NULL AS label, c.content, u.username,
                       'comment' AS type, c.post_id
                FROM comments c
                INNER JOIN users u ON u.id = c.user_id
            ) timeline
            ORDER BY created_at DESC
            LIMIT :limit"
        );
        $reqPrepa->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $reqPrepa->execute();

        $entries = [];
        foreach ($reqPrepa->fetchAll() as $ligne) {
            $type = (string) $ligne['type'];
            $label = $type === HistoryEntry::TYPE_POST
                ? (string) $ligne['label']
                : 'Commentaire sur le post #' . (int) $ligne['post_id'];

            $entries[] = new HistoryEntry(
                $type,
                (int) $ligne['id'],
                $label,
                (string) $ligne['content'],
                (string) $ligne['username'],
                (string) $ligne['created_at']
            );
        }

        return $entries;
    }
}
