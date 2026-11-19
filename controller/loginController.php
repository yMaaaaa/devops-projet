<?php
session_start();

// Inclusion des fichiers nécessaires
require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../dao/UserDAO.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $password = $_POST['mdp'] ?? '';

    if (!empty($identifiant) && !empty($password)) {
        // On sépare le nom et le prénom via le point (.)
        $parts = explode('.', $identifiant);

        if (count($parts) === 2) {
            $nom = trim($parts[0]);
            $prenom = trim($parts[1]);

            try {
                // Récupération de la connexion PDO (selon ta classe de connexion)
                $pdo = Connexion::getPdo(); 
                
                // Instanciation du DAO User
                $userDAO = new UserDAO($pdo);
                
                // Recherche de l'utilisateur
                $user = $userDAO->findByNomAndPrenom($nom, $prenom);

                // Vérification si l'utilisateur existe et si le mot de passe correspond au hash stocké
                if ($user !== null && password_verify($password, $user->getMdp())) {
                    // Connexion réussie : stockage des données en session
                    $_SESSION['user_id'] = $user->getId();
                    $_SESSION['user_prenom'] = $user->getPrenom();
                    $_SESSION['user_nom'] = $user->getNom();
                    $_SESSION['user_role'] = $user->getRole();

                    // Redirection vers l'accueil
                    header('Location: ../public/index.php');
                    exit();
                } else {
                    // Erreur d'identifiants
                    header('Location: ../view/login.php?error=1');
                    exit();
                }
            } catch (Exception $e) {
                echo "Erreur technique : " . $e->getMessage();
            }
        } else {
            // Format nom.prenom invalide
            header('Location: ../view/login.php?error=1');
            exit();
        }
    } else {
        header('Location: ../view/login.php?error=1');
        exit();
    }
}