<?php
// profile.php — Version VULNÉRABLE
require_once 'session.php';
require_once 'db.php';
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bio     = $_POST['bio'];
    $website = $_POST['website'];
    // ⚠️ FAILLE : stockage sans validation
    $stmt = $pdo->prepare('UPDATE profils SET bio=?, website=? WHERE user_id=?');
    $stmt->execute([$bio, $website, $user_id]);
}

$stmt = $pdo->prepare('SELECT * FROM profils WHERE user_id = ?');
$stmt->execute([$user_id]);
$profil = $stmt->fetch();

// Si le profil n'existe pas encore pour cet utilisateur, on en crée un vide
if (!$profil) {
    $pdo->prepare('INSERT INTO profils (user_id, bio, website) VALUES (?, ?, ?)')
        ->execute([$user_id, '', '']);
    $profil = ['user_id' => $user_id, 'bio' => '', 'website' => ''];
}
?>
<!DOCTYPE html>
<html><head><meta charset='UTF-8'><title>Mon profil</title></head>
<body>
  <h1>Mon profil</h1>
  <p><a href="index.php">&larr; Retour à l'accueil</a></p>

  <!-- ⚠️ FAILLE : affichage sans encodage -->
  <p>Bio : <?= $profil['bio'] ?></p>
  <p>Site : <a href='<?= $profil['website'] ?>'><?= $profil['website'] ?></a></p>

  <form method='post'>
    <label>Bio :<br><textarea name='bio' rows='3' cols='50'><?= $profil['bio'] ?></textarea></label><br><br>
    <label>Site web : <input type='text' name='website' value='<?= $profil['website'] ?>' size='40'></label><br><br>
    <input type='submit' value='Enregistrer'>
  </form>
</body></html>
