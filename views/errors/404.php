<?php
// views/errors/404.php
$titre = 'Page introuvable';
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
?>

    <main class="page-shell">
        <section class="search-panel">
            <h1>Page introuvable</h1>
            <p class="empty-state">La page demandée n'existe pas (erreur 404).</p>
            <a href="<?= url('/') ?>" class="primary-btn">Retour à l'accueil</a>
        </section>
    </main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
