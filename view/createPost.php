<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un post - Ludik & Serious</title>
    <!-- Copie ton <style> ici -->
</head>
<body>
<div class="form-card">
    <h2>Créer une publication</h2>
    <!-- Le contrôleur est dans ../controller/ -->
    <form action="../controller/postController.php" method="POST">
        <div class="form-group">
            <label for="titre">Titre (max 50 caractères) :</label>
            <input type="text" id="titre" name="titre" maxlength="50" required>
        </div>
        
        <div class="form-group">
            <label for="description">Description (max 100 caractères) :</label>
            <textarea id="description" name="description" maxlength="100"></textarea>
        </div>

        <div class="form-group">
            <label for="projet">Nom du projet :</label>
            <input type="text" id="projet" name="projet" maxlength="50" required>
        </div>

        <button type="submit" class="btn">Publier</button>
    </form>
    <div class="back-link">
        <!-- Retour direct vers la page d'accueil dans public/ -->
        <a href="../public/index.php">← Retour à l'accueil</a>
    </div>
</div>
</body>
</html>