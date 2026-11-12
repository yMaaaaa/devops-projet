<?php
/**
 * views/home/index.php
 * @var \App\Models\Post[] $recentPosts
 * @var int $totalPosts
 * @var int $totalUsers
 * @var int $totalComments
 */
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
?>

    <main class="page-shell">
        <section class="hero">
            <div class="hero-grid">
                <div>
                    <div class="eyebrow">Prototype d'interface</div>
                    <h1>Une place pour les idées, les réactions et les discussions.</h1>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut volutpat risus at mauris efficitur,
                        nec convallis sapien ullamcorper. Ce prototype remplace le contexte initial par un espace de
                        discussion neutre, pensé comme une petite commune de contenus et d'arguments.
                    </p>
                    <div class="hero-actions">
                        <a href="<?= url('/posts') ?>" class="primary-btn">Créer un post</a>
                        <a href="<?= url('/search') ?>" class="secondary-btn">Rechercher</a>
                    </div>
                </div>
                <div>
                    <img src="<?= asset('img/ludik-serious-mark.svg') ?>" alt="Logo Ludik & Serious" style="max-width: 280px; margin: 0 auto;">
                </div>
            </div>
        </section>

        <section class="card-grid">
            <article class="card">
                <div class="eyebrow">Posts</div>
                <div class="stat-value"><?= $totalPosts ?></div>
                <p>Contributions publiées dans le réseau.</p>
            </article>
            <article class="card">
                <div class="eyebrow">Membres</div>
                <div class="stat-value"><?= $totalUsers ?></div>
                <p>Utilisateurs actifs dans le prototype.</p>
            </article>
            <article class="card">
                <div class="eyebrow">Commentaires</div>
                <div class="stat-value"><?= $totalComments ?></div>
                <p>Réactions et échanges enregistrés.</p>
            </article>
        </section>

        <section class="content-layout">
            <div class="feed">
                <div class="meta-row">
                    <h2>Les derniers posts</h2>
                    <a href="<?= url('/posts') ?>" class="inline-link">Voir tout</a>
                </div>

                <?php if ($recentPosts): ?>
                    <?php foreach ($recentPosts as $post): ?>
                        <article class="post-item">
                            <div class="meta-row">
                                <strong><?= e($post->getUsername()) ?></strong>
                                <span><?= formatDate($post->getCreatedAt()) ?></span>
                            </div>
                            <h3 class="post-title"><?= e($post->getTitle()) ?></h3>
                            <p class="post-body"><?= e($post->getContent()) ?></p>
                            <div class="post-actions">
                                <span class="tag blue"><?= $post->getCommentsCount() ?> commentaires</span>
                                <a href="<?= url('/posts') ?>#post-<?= (int) $post->getId() ?>" class="inline-link">Ouvrir</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-state">Aucun post pour l'instant. Soyez le premier à publier.</p>
                <?php endif; ?>
            </div>

            <aside class="sidebar">
                <h3>À retenir</h3>
                <p class="post-body">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur et elit id est posuere volutpat vitae et nulla.</p>
                <div class="inline-actions">
                    <a href="<?= url('/login') ?>" class="inline-link">Se connecter</a>
                    <a href="<?= url('/history') ?>" class="inline-link">Historique</a>
                </div>
            </aside>
        </section>
    </main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
