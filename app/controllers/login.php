<?php
require_once __DIR__ . '/app/bootstrap.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Veuillez renseigner un identifiant et un mot de passe.';
    } else {
        $userDao = new UserDao($pdo);
        $user = $userDao->findByUsername($username);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
            ];
            session_regenerate_id(true);
            redirect('index.php');
        }

        $error = 'Identifiants incorrects.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Ludik &amp; Serious</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/theme.js" defer></script>
</head>
<body data-theme="light">
    <div class="auth-layout">
        <div class="auth-card">
            <div class="auth-brand">
                <a href="index.php" aria-label="Retour à l'accueil">
                    <img src="assets/img/ludik-serious-mark.svg" alt="Logo Ludik & Serious">
                </a>
            </div>

            <h1 style="text-align: center; margin-bottom: 20px;">Connexion</h1>

            <?php if ($error !== ''): ?>
                <div class="alert error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <div class="input-row">
                    <label for="username">Identifiant</label>
                    <input id="username" name="username" type="text" value="" required>
                </div>

                <div class="input-row">
                    <label for="password">Mot de passe</label>
                    <input id="password" name="password" type="password" required>
                </div>

                <button type="submit" class="primary-btn" style="width: 100%;">Se connecter</button>
            </form>

            <p style="text-align: center; margin-top: 18px; color: var(--muted);">
                Démo : <strong>demo</strong> / <strong>demo123</strong>
            </p>
        </div>
    </div>
</body>
</html>
