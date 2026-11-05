<?php
require_once __DIR__ . '/app/bootstrap.php';
requireLogin();

$userId = (int) $_SESSION['user']['id'];
$userDao = new UserDao($pdo);
$user = $userDao->findById($userId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $bio = trim((string) ($_POST['bio'] ?? ''));
    $website = trim((string) ($_POST['website'] ?? ''));
    $website = filter_var($website, FILTER_SANITIZE_URL);

    if ($website !== '' && !filter_var($website, FILTER_VALIDATE_URL)) {
        $website = '';
    }

    $userDao->updateProfile($userId, $bio, $website);
    $user = $userDao->findById($userId);
    $_SESSION['success'] = 'Profil mis à jour.';
    redirect('profile.php');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil | Ludik &amp; Serious</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/theme.js" defer></script>
</head>
<body data-theme="light">
    <?php $activePage = 'profile'; require __DIR__ . '/app/partials/header.php'; ?>

    <main class="page-shell">
        <section class="profile-panel">
            <div class="meta-row">
                <h1>Mon profil</h1>
                <span class="tag blue"><?= e($_SESSION['user']['username']) ?></span>
            </div>

            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert success"><?= e($_SESSION['success']) ?></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <div class="form-grid" style="margin-top: 18px;">
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <label>
                        Bio
                        <textarea name="bio" placeholder="Parlez de vous..."><?= e((string) ($user['bio'] ?? '')) ?></textarea>
                    </label>

                    <label style="margin-top: 12px;">
                        Site web
                        <input type="url" name="website" value="<?= e((string) ($user['website'] ?? '')) ?>" placeholder="https://votre-site.fr">
                    </label>

                    <div class="form-footer" style="margin-top: 18px;">
                        <span class="tag orange">Sécurisé</span>
                        <button type="submit" class="primary-btn">Enregistrer</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/app/partials/footer.php'; ?>
</body>
</html>
