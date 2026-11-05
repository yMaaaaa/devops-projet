<?php
// session.php — Gestion de session (version volontairement non sécurisée)
session_start();

// Simule une connexion automatique pour le TP
if (!isset($_SESSION['user'])) {
    $_SESSION['user']    = 'alice';
    $_SESSION['role']    = 'user';
    $_SESSION['user_id'] = 2;
    // Cookie de session visible par JavaScript (volontairement non HttpOnly)
    // => C'est la faille exploitée dans la Partie 3 du TP
}
?>
