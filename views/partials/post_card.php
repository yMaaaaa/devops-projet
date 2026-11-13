<?php
/** @var \App\Model\Post $post */

$nb = $post->getNbCommentaires();
?>
<article class="card post-card">
    <header class="post-card__meta">
        <?php if ($post->getProjetTitre()): ?>
            <a class="tag" href="<?= e(url('/posts?projet=' . $post->getProjetId())) ?>"><?= e($post->getProjetTitre()) ?></a>
            <span class="post-card__dot">•</span>
        <?php endif; ?>
        <span>Publié par <strong><?= e($post->getAuteur()) ?></strong></span>
        <span class="post-card__dot">•</span>
        <time datetime="<?= e(format_date($post->getDateDePublication(), 'c')) ?>">
            <?= e(format_date($post->getDateDePublication(), 'd/m/Y à H:i')) ?>
        </time>
    </header>

    <h3 class="post-card__title">
        <!-- Le lien du titre couvre toute la carte (voir .post-card__link::after) -->
        <a class="post-card__link" href="<?= e(url('/posts/' . $post->getId())) ?>"><?= e($post->getTitre()) ?></a>
    </h3>

    <?php if ($post->getDescription()): ?>
        <p class="post-card__body"><?= e($post->getDescription()) ?></p>
    <?php endif; ?>

    <footer class="post-card__footer">
        <span class="post-card__action">💬 <?= $nb ?> commentaire<?= $nb > 1 ? 's' : '' ?></span>
    </footer>
</article>
