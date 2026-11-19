<?php

    enum Role : string {
    case UTILISATEUR = 'Utilisateur';
    case GERANT = 'Gérant';
    case CYBERSECURITE = 'Cybersécurité';
    case CONSULTANT_JURIDIQUE = 'Consultant Juridique';
    case RESPONSABLE_PRODUIT = 'Responsable Produit';
    case RESPONSABLE_EXPERIMENTATION = 'Responsable Expérimentation';
    case RESPONSABLE_TECHNIQUE = 'Responsable Technique';
    }

class User {
    // Attributs
    private int $id;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $mdp;
    private Role $role;
    private int $projet;

    // Constructeur
    public function __construct(int $id, string $nom,string $prenom,string $email,string $mdp,string $role,int $projet ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->mdp = $mdp;
        $this->role = $role;
        $this->projet = $projet;
    }


    // Getters
    public function getId(): int{
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getPrenom(): string {
        return $this->prenom;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getMdp(): string {
        return $this->mdp;
    }

    public function getRole(): Role {
        return $this->role;
    }

    public function getProjet(): int {
        return $this->projet;
    }

    // Setters
    public function setNom(string $nom): void {
        $this->nom = $nom;
    }

    public function setPrenom(string $prenom): void {
        $this->prenom = $prenom;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function setMdp(string $mdp): void {
        $this->mdp = $mdp;
    }

    public function setRole(string $role): void {
        $this->role = $role;
    }

    public function setProjet(int $projet): void {
        $this->projet = $projet;
    }


}
