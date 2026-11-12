<?php
require_once __DIR__ . '/app/bootstrap.php';
requireLogin();

$postDao = new PostDao($pdo);
$timeline = $postDao->getLatestHistory(20);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique | Ludik &amp; Serious</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/theme.js" defer></script>
</head>
<body data-theme="light">
    <?php $activePage = 'history'; require __DIR__ . '/app/partials/header.php'; ?>

    <main class="page-shell">
        <section class="timeline">
            <h1>Historique</h1>
            <?php if ($timeline): ?>
                <?php foreach ($timeline as $item): ?>
                    <article class="timeline-item">
                        <div class="meta-row">
                            <strong><?= e($item['type'] === 'post' ? 'Post' : 'Commentaire') ?></strong>
                            <span><?= formatDate($item['created_at']) ?></span>
                        </div>
                        <p><strong><?= e($item['username']) ?></strong> · <?= e($item['label']) ?></p>
                        <p class="post-body"><?= e($item['content']) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">Aucun historique pour le moment.</p>
            <?php endif; ?>
        </section>
    </main>

    <?php require __DIR__ . '/app/partials/footer.php'; ?>
</body>
</html>
