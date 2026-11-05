<?php
// comments.php — Version VULNÉRABLE
require_once 'session.php';
require_once 'db.php';
$livre_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Enregistrement d'un commentaire sans traitement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auteur  = $_POST['auteur'];
    $contenu = $_POST['contenu'];
    // ⚠️ FAILLE : données stockées telles quelles en base
    $stmt = $pdo->prepare('INSERT INTO commentaires (livre_id, auteur, contenu) VALUES (?,?,?)');
    $stmt->execute([$livre_id, $auteur, $contenu]);
}

// Récupération des commentaires
$stmt = $pdo->prepare('SELECT * FROM commentaires WHERE livre_id = ? ORDER BY created_at DESC');
$stmt->execute([$livre_id]);
$comments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html><head><meta charset='UTF-8'><title>Commentaires</title></head>
<body>
  <h1>Commentaires</h1>
  <p><a href="index.php">&larr; Retour à l'accueil</a></p>

  <!-- ⚠️ FAILLE : affichage sans encodage -->
  <?php foreach ($comments as $c): ?>
  <div style='border:1px solid #ccc; margin:8px; padding:8px;'>
    <strong><?= $c['auteur'] ?></strong>
    <p><?= $c['contenu'] ?></p>
    <small><?= $c['created_at'] ?></small>
  </div>
  <?php endforeach; ?>

  <h2>Ajouter un commentaire</h2>
  <form method='post'>
    <label>Pseudo : <input type='text' name='auteur' value='<?= $_SESSION['user'] ?>'></label><br><br>
    <label>Commentaire :<br><textarea name='contenu' rows='4' cols='50'></textarea></label><br><br>
    <input type='submit' value='Publier'>
  </form>
</body></html>
