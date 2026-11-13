<?php
/** @var \App\Model\Post $post */
?>
<article class="card idea-card">
    <?php if ($post->getProjetTitre()): ?>
        <div class="idea-card__meta">
            <a class="tag" href="<?= e(url('/posts?projet=' . $post->getProjetId())) ?>"><?= e($post->getProjetTitre()) ?></a>
        </div>
    <?php endif; ?>
    <h3><a href="<?= e(url('/posts/' . $post->getId())) ?>"><?= e($post->getTitre()) ?></a></h3>
    <p class="muted"><?= e($post->getDescription()) ?></p>
    <footer class="idea-card__footer muted">
        <span><?= e($post->getAuteur()) ?> · <?= e(format_date($post->getDateDePublication())) ?></span>
        <span>💬 <?= $post->getNbCommentaires() ?></span>
    </footer>
</article>
