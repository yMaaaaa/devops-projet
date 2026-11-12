<?php
// dao/UserDAO.php
// Accès à la table users.

declare(strict_types=1);

namespace App\Dao;

use App\Models\User;

require_once __DIR__ . '/DAO.php';
require_once __DIR__ . '/../models/User.php';

class UserDAO extends DAO
{
    public function findByUsername(string $username): ?User
    {
        $reqPrepa = $this->db->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        $reqPrepa->bindValue(':username', $username, \PDO::PARAM_STR);
        $reqPrepa->execute();

        $ligne = $reqPrepa->fetch();

        return $ligne ? $this->hydrate($ligne) : null;
    }

    public function findById(int $id): ?User
    {
        $reqPrepa = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $reqPrepa->bindValue(':id', $id, \PDO::PARAM_INT);
        $reqPrepa->execute();

        $ligne = $reqPrepa->fetch();

        return $ligne ? $this->hydrate($ligne) : null;
    }

    /**
     * Enregistre la bio et le site web de l'utilisateur.
     */
    public function updateProfile(User $user): bool
    {
        $reqPrepa = $this->db->prepare('UPDATE users SET bio = :bio, website = :website WHERE id = :id');
        $reqPrepa->bindValue(':bio', $user->getBio(), \PDO::PARAM_STR);
        $reqPrepa->bindValue(':website', $user->getWebsite(), \PDO::PARAM_STR);
        $reqPrepa->bindValue(':id', $user->getId(), \PDO::PARAM_INT);

        return $reqPrepa->execute();
    }

    public function count(): int
    {
        return $this->countRows('users');
    }

    /**
     * Transforme une ligne SQL (tableau) en objet User.
     */
    private function hydrate(array $ligne): User
    {
        return new User(
            (string) $ligne['username'],
            (string) $ligne['email'],
            (string) $ligne['password_hash'],
            (string) ($ligne['avatar'] ?? 'default.png'),
            (string) ($ligne['bio'] ?? ''),
            (string) ($ligne['website'] ?? ''),
            (int) $ligne['id'],
            isset($ligne['created_at']) ? (string) $ligne['created_at'] : null
        );
    }
}
