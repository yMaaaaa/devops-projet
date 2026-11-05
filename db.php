<?php
// db.php — Connexion PDO (version volontairement vulnérable pour TP)
$host   = 'localhost';
$dbname = 'bibliotheque';
$user   = 'root';
$pass   = '';

try {
    // PDO est utilisé ici, MAIS sans requêtes préparées dans login.php et search.php
    // => La faille vient de la concaténation dans les requêtes, pas de l'objet de connexion
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );

    // Mode d'erreur silencieux volontaire pour le TP
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}
?>
