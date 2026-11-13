<?php

declare(strict_types=1);

namespace App\DAO;

use App\Model\Entity;
use App\Model\Enum\Role;
use App\Model\User;

/**
 * @extends AbstractDAO<User>
 */
class UserDAO extends AbstractDAO
{
    private const SELECT_DETAILS = <<<'SQL'
        SELECT u.*, p.titre AS projet_titre
          FROM `user` u
          LEFT JOIN projet p ON p.id = u.projet
        SQL;

    protected function getTable(): string
    {
        return 'user';
    }

    protected function getEntityClass(): string
    {
        return User::class;
    }

    public function findById(int $id): ?User
    {
        return $this->fetchOne(self::SELECT_DETAILS . ' WHERE u.id = :id', ['id' => $id]);
    }

    /** @return list<User> */
    public function findAll(): array
    {
        return $this->fetchAll(self::SELECT_DETAILS . ' ORDER BY u.nom, u.prenom');
    }

    /**
     * Recherche par identifiant de connexion "nom.prenom".
     * La comparaison ignore la casse et les accents (collation utf8mb4_unicode_ci).
     */
    public function findByLogin(string $login): ?User
    {
        $parts = explode('.', trim($login), 2);
        if (count($parts) !== 2 || $parts[0] === '' || $parts[1] === '') {
            return null;
        }

        return $this->findByNomPrenom($parts[0], $parts[1]);
    }

    public function findByNomPrenom(string $nom, string $prenom): ?User
    {
        return $this->fetchOne(
            self::SELECT_DETAILS . ' WHERE u.nom = :nom AND u.prenom = :prenom',
            ['nom' => trim($nom), 'prenom' => trim($prenom)],
        );
    }

    /** @param int|null $exceptId id à ignorer (l'utilisateur qui modifie son propre email) */
    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        $stmt = $this->db()->prepare('SELECT 1 FROM `user` WHERE email = :email AND id <> :except');
        $stmt->execute(['email' => mb_strtolower(trim($email)), 'except' => $exceptId ?? 0]);

        return $stmt->fetchColumn() !== false;
    }

    /** @return list<User> membres d'un projet */
    public function findByProjet(int $projetId): array
    {
        return $this->fetchAll(
            self::SELECT_DETAILS . ' WHERE u.projet = :projet ORDER BY u.nom, u.prenom',
            ['projet' => $projetId],
        );
    }

    protected function hydrate(array $row): User
    {
        return (new User())
            ->setId((int) $row['id'])
            ->setNom($row['nom'])
            ->setPrenom($row['prenom'])
            ->setEmail($row['email'])
            ->setMdp($row['mdp'])
            ->setRole(Role::tryFrom((string) $row['role']) ?? Role::Utilisateur) // rôle vide/invalide => Utilisateur
            ->setProjetId($row['projet'] !== null ? (int) $row['projet'] : null)
            ->setProjetTitre($row['projet_titre'] ?? null);
    }

    /** @param User $entity */
    protected function insert(Entity $entity): User
    {
        $id = $this->executeInsert(
            'INSERT INTO `user` (nom, prenom, email, mdp, role, projet)
             VALUES (:nom, :prenom, :email, :mdp, :role, :projet)',
            $this->toRow($entity),
        );

        return $this->findById($id);
    }

    /** @param User $entity */
    protected function update(Entity $entity): User
    {
        $this->execute(
            'UPDATE `user` SET nom = :nom, prenom = :prenom, email = :email, mdp = :mdp, role = :role, projet = :projet
              WHERE id = :id',
            $this->toRow($entity) + ['id' => $entity->getId()],
        );

        return $this->findById($entity->getId());
    }

    private function toRow(User $user): array
    {
        return [
            'nom'    => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'email'  => $user->getEmail(),
            'mdp'    => $user->getMdp(),
            'role'   => $user->getRole()->value,
            'projet' => $user->getProjetId(),
        ];
    }
}
