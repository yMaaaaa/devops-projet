<?php

declare(strict_types=1);

namespace App\Model;

use App\Model\Enum\Role;

/**
 * Utilisateur (table `user`).
 * Identifiant de connexion : nom.prenom (ex : dupont.jean).
 */
class User extends Entity
{
    private string $nom = '';
    private string $prenom = '';
    private string $email = '';
    private string $mdp = '';          // hash du mot de passe
    private Role $role = Role::Utilisateur;
    private ?int $projetId = null;

    // Donnée d'affichage (jointure), non persistée
    private ?string $projetTitre = null;

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getFullName(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }

    /** Identifiant de connexion : nom.prenom en minuscules. */
    public function getLogin(): string
    {
        return self::buildLogin($this->nom, $this->prenom);
    }

    public static function buildLogin(string $nom, string $prenom): string
    {
        return mb_strtolower($nom . '.' . $prenom);
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = mb_strtolower(trim($email));

        return $this;
    }

    public function getMdp(): string
    {
        return $this->mdp;
    }

    /** Définit le hash tel que stocké en base. */
    public function setMdp(string $hash): static
    {
        $this->mdp = $hash;

        return $this;
    }

    /** Hache et définit un nouveau mot de passe. */
    public function setPlainPassword(string $password): static
    {
        $this->mdp = password_hash($password, PASSWORD_DEFAULT);

        return $this;
    }

    public function checkPassword(string $password): bool
    {
        return password_verify($password, $this->mdp);
    }

    public function getRole(): Role
    {
        return $this->role;
    }

    public function setRole(Role $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getProjetId(): ?int
    {
        return $this->projetId;
    }

    public function setProjetId(?int $projetId): static
    {
        $this->projetId = $projetId;

        return $this;
    }

    public function getProjetTitre(): ?string
    {
        return $this->projetTitre;
    }

    public function setProjetTitre(?string $projetTitre): static
    {
        $this->projetTitre = $projetTitre;

        return $this;
    }
}
