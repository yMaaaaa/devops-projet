<?php
require_once __DIR__ . '/app/bootstrap.php';
requireLogin();

$postDao = new PostDao($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $title = trim((string) ($_POST['title'] ?? ''));
    $content = trim((string) ($_POST['content'] ?? ''));

    if ($title !== '' && $content !== '') {
        $postDao->create((int) $_SESSION['user']['id'], $title, $content);
        redirect('posts.php');
    }
}

$posts = $postDao->listRecent(15);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts | Ludik &amp; Serious</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/theme.js" defer></script>
</head>
<body data-theme="light">
    <?php $activePage = 'posts'; require __DIR__ . '/app/partials/header.php'; ?>

    <main class="page-shell">
        <section class="content-layout">
            <div class="feed">
                <div class="meta-row">
                    <h1>Créer et voir les posts</h1>
                </div>

                <?php foreach ($posts as $post): ?>
                    <article class="post-item" id="post-<?= (int) $post['id'] ?>">
                        <div class="meta-row">
                            <strong><?= e($post['username']) ?></strong>
                            <span><?= formatDate($post['created_at']) ?></span>
                        </div>
                        <h2 class="post-title"><?= e($post['title']) ?></h2>
                        <p class="post-body"><?= e($post['content']) ?></p>
                        <div class="post-actions">
                            <span class="tag blue"><?= (int) $post['comments_count'] ?> commentaires</span>
                        </div>

                        <?php $comments = $postDao->getComments((int) $post['id']); ?>
                        <?php if ($comments): ?>
                            <div class="comment-list">
                                <?php foreach ($comments as $comment): ?>
                                    <div class="comment-item">
                                        <div class="meta-row">
                                            <strong><?= e($comment['username']) ?></strong>
                                            <span><?= formatDate($comment['created_at']) ?></span>
                                        </div>
                                        <p class="post-body"><?= e($comment['content']) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <aside class="sidebar">
                <h2>Publier un post</h2>
                <form method="post" class="form-grid">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <label>
                        Titre
                        <input type="text" name="title" maxlength="120" required>
                    </label>
                    <label>
                        Contenu
                        <textarea name="content" minlength="10" required></textarea>
                    </label>
                    <div class="form-footer">
                        <span class="tag orange">Placeholder</span>
                        <button type="submit" class="primary-btn">Publier</button>
                    </div>
                </form>
            </aside>
        </section>
    </main>

    <?php require __DIR__ . '/app/partials/footer.php'; ?>
</body>
</html>
