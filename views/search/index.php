<?php
/**
 * views/search/index.php
 * @var string $query
 * @var \App\Models\Post[] $results
 */
$titre = 'Recherche';
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
?>

    <main class="page-shell">
        <section class="search-panel">
            <h1>Recherche de posts</h1>
            <form method="get" action="<?= url('/search') ?>" class="search-form">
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
                            <strong><?= e($post->getUsername()) ?></strong>
                            <span><?= formatDate($post->getCreatedAt()) ?></span>
                        </div>
                        <h2 class="post-title"><?= e($post->getTitle()) ?></h2>
                        <p class="post-body"><?= e($post->getContent()) ?></p>
                        <div class="post-actions">
                            <span class="tag orange"><?= $post->getCommentsCount() ?> commentaires</span>
                            <a href="<?= url('/posts') ?>#post-<?= (int) $post->getId() ?>" class="inline-link">Voir le post</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">Aucun résultat ne correspond à cette recherche. Essayez un autre mot-clé.</p>
            <?php endif; ?>
        </section>
    </main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
