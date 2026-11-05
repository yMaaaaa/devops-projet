<?php
// search_xss.php — Version VULNÉRABLE (XSS réfléchi)
require_once 'session.php';
require_once 'db.php';
$q       = isset($_GET['q']) ? $_GET['q'] : '';
$results = [];
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM livres WHERE titre LIKE ? OR auteur LIKE ?');
    $stmt->execute(['%'.$q.'%', '%'.$q.'%']);
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html><head><meta charset='UTF-8'><title>Recherche</title></head>
<body>
  <h1>Recherche</h1>
  <p><a href="index.php">&larr; Retour à l'accueil</a></p>

  <form method='get'>
    <input type='text' name='q' value='<?= $q ?>'>
    <input type='submit' value='Rechercher'>
  </form>

  <!-- ⚠️ FAILLE : terme de recherche affiché sans encodage -->
  <?php if ($q !== ''): ?>
    <p>Résultats pour : <strong><?= $q ?></strong></p>
  <?php endif; ?>

  <?php foreach ($results as $r): ?>
    <p><?= $r['titre'] ?> — <?= $r['auteur'] ?></p>
  <?php endforeach; ?>
</body></html>
