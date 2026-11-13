<?php

use App\Core\View;

/** @var \App\Model\Post[] $latestPosts */
?>
<section class="hero">
    <h1>Une idée ? Partagez-la.</h1>
    <p class="muted">Tous les posts de l'équipe au même endroit : publiez, commentez, échangez.</p>
    <a class="btn btn--secondary" href="<?= e(url('/posts/create')) ?>">Publier un post</a>
</section>

<section>
    <h2>Derniers posts</h2>
    <?php if ($latestPosts === []): ?>
        <p class="muted">Aucun post pour le moment. Soyez le premier !</p>
    <?php endif; ?>
    <div class="post-list">
        <?php foreach ($latestPosts as $post): ?>
            <?= View::partial('partials/post_card', ['post' => $post]) ?>
        <?php endforeach; ?>
    </div>
</section>
