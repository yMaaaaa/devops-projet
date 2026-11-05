<?php require_once 'session.php'; ?>
<!DOCTYPE html>
<html><head><meta charset='UTF-8'><title>Projet Boite à Idées</title></head>
<body>
  <h1>Projet Boite à Idées — Application de Partage d'Idées.</h1>
  <p>Connecté en tant que : <strong><?= htmlspecialchars($_SESSION['user']) ?></strong> (rôle : <?= htmlspecialchars($_SESSION['role']) ?>)</p>

  <h2>Pages consultables : </h2>
  <ul>
    <li><a href="search_xss.php">Recherche</a></li>
    <li><a href="comments.php?id=1">Créer ou voir les posts</a></li>
    <li><a href="profile.php">Mon profil</a></li>
    <li><a href="dom_xss.php">(Bouton thème clair / thème sombre ici)</a></li>
  </ul>
</body></html>