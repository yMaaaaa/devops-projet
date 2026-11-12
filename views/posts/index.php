<?php
/**
 * views/posts/index.php
 * @var \App\Models\Post[] $posts
 * @var string $error
 * @var string $oldTitle
 * @var string $oldContent
 */
$titre = 'Posts';
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
?>

    <main class="page-shell">
        <section class="content-layout">
            <div class="feed">
                <div class="meta-row">
                    <h1>Créer et voir les posts</h1>
                </div>

                <?php foreach ($posts as $post): ?>
                    <article class="post-item" id="post-<?= (int) $post->getId() ?>">
                        <div class="meta-row">
                            <strong><?= e($post->getUsername()) ?></strong>
                            <span><?= formatDate($post->getCreatedAt()) ?></span>
                        </div>
                        <h2 class="post-title"><?= e($post->getTitle()) ?></h2>
                        <p class="post-body"><?= e($post->getContent()) ?></p>
                        <div class="post-actions">
                            <span class="tag blue"><?= $post->getCommentsCount() ?> commentaires</span>
                        </div>

                        <?php if ($post->getComments()): ?>
                            <div class="comment-list">
                                <?php foreach ($post->getComments() as $comment): ?>
                                    <div class="comment-item">
                                        <div class="meta-row">
                                            <strong><?= e($comment->getUsername()) ?></strong>
                                            <span><?= formatDate($comment->getCreatedAt()) ?></span>
                                        </div>
                                        <p class="post-body"><?= e($comment->getContent()) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <aside class="sidebar">
                <h2>Publier un post</h2>

                <?php if ($error !== ''): ?>
                    <div class="alert error"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= url('/posts') ?>" class="form-grid">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <label>
                        Titre
                        <input type="text" name="title" maxlength="120" value="<?= e($oldTitle) ?>" required>
                    </label>
                    <label>
                        Contenu
                        <textarea name="content" minlength="10" required><?= e($oldContent) ?></textarea>
                    </label>
                    <div class="form-footer">
                        <span class="tag orange">Placeholder</span>
                        <button type="submit" class="primary-btn">Publier</button>
                    </div>
                </form>
            </aside>
        </section>
    </main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
