<?php
require_once __DIR__ . '/app/bootstrap.php';

$query = trim((string) ($_GET['q'] ?? ''));
$postDao = new PostDao($pdo);
$results = $query !== '' ? $postDao->search($query) : $postDao->listRecent(8);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche | Ludik &amp; Serious</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/theme.js" defer></script>
</head>
<body data-theme="light">
    <?php $activePage = 'search'; require __DIR__ . '/app/partials/header.php'; ?>

    <main class="page-shell">
        <section class="search-panel">
            <h1>Recherche de posts</h1>
            <form method="get" class="search-form">
                <input type="search" name="q" value="<?= e($query) ?>" placeholder="Rechercher un titre, un contenu ou un auteur..." aria-label="Recherche">
                <button type="submit" class="primary-btn">Chercher</button>
            </form>

            <?php if ($query !== ''): ?>
                <p class="empty-state">Résultats pour : <strong><?= e($query) ?></strong></p>
            <?php endif; ?>

            <?php if ($results): ?>
                <?php foreach ($results as $post): ?>
                    <article class="post-item">
                        <div class="meta-row">
                            <strong><?= e($post['username']) ?></strong>
                            <span><?= formatDate($post['created_at']) ?></span>
                        </div>
                        <h2 class="post-title"><?= e($post['title']) ?></h2>
                        <p class="post-body"><?= e($post['content']) ?></p>
                        <div class="post-actions">
                            <span class="tag orange"><?= (int) $post['comments_count'] ?> commentaires</span>
                            <a href="posts.php#post-<?= (int) $post['id'] ?>" class="inline-link">Voir le post</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">Aucun résultat ne correspond à cette recherche. Essayez un autre mot-clé.</p>
            <?php endif; ?>
        </section>
    </main>

    <?php require __DIR__ . '/app/partials/footer.php'; ?>
</body>
</html>
