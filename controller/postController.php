<?php
session_start();
require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../dao/UserDAO.php';
require_once __DIR__ . '/../model/post.php';
require_once __DIR__ . '/../dao/postDAO.php';

// Vérification de la connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: ../view/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $projetNom = trim($_POST['projet'] ?? '');

    if (!empty($titre) && !empty($projetNom)) {
        try {
            $pdo = Connexion::getPdo();
            
            // Récupérer l'objet User complet de l'utilisateur connecté
            $userDAO = new UserDAO($pdo);
            $user = $userDAO->findById($_SESSION['user_id']);

            if ($user !== null) {
                // Création de l'objet Post (le constructeur gère le titre, l'user, la date, etc.)
                $nouveauPost = new Post(
                    titre: $titre,
                    user: $user,
                    projet: $projetNom,
                    description: $description !== '' ? $description : null,
                    dateDePublication: new DateTimeImmutable()
                );

                // Utilisation de ta fonction de DAO pour l'insérer
                $postDAO = new PostDAO();
                $postDAO->creatPost($nouveauPost);

                // Redirection vers l'accueil pour voir le post s'afficher
                header('Location: ../public/index.php');
                exit();
            }
        } catch (Exception $e) {
            echo "Erreur lors de la création du post : " . $e->getMessage();
        }
    }
}