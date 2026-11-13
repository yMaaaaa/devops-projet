<?php

use App\Core\Auth;
use App\Model\Commentaire;

/** @var \App\Model\Post $post */
/** @var Commentaire[] $commentaires */
/** @var bool $canEdit */
?>
<p><a href="<?= e(url('/posts')) ?>">← Tous les posts</a></p>

<article class="card idea">
    <?php if ($post->getProjetTitre()): ?>
        <div class="idea-card__meta">
            <a class="tag" href="<?= e(url('/posts?projet=' . $post->getProjetId())) ?>"><?= e($post->getProjetTitre()) ?></a>
        </div>
    <?php endif; ?>

    <h1><?= e($post->getTitre()) ?></h1>
    <p class="muted">
        Publié par <strong><?= e($post->getAuteur()) ?></strong>
        le <?= e(format_date($post->getDateDePublication(), 'd/m/Y à H:i')) ?>
    </p>

    <div class="idea__body"><?= nl2br(e($post->getDescription())) ?></div>

    <?php if ($canEdit): ?>
        <div class="idea__actions">
            <a class="btn" href="<?= e(url('/posts/' . $post->getId() . '/edit')) ?>">Modifier</a>
            <form method="post" action="<?= e(url('/posts/' . $post->getId() . '/delete')) ?>" class="inline"
                  onsubmit="return confirm('Supprimer définitivement ce post et ses commentaires ?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn--danger">Supprimer</button>
            </form>
        </div>
    <?php endif; ?>
</article>

<section id="commentaires" class="comments">
    <h2>Commentaires (<?= count($commentaires) ?>)</h2>

    <?php foreach ($commentaires as $commentaire): ?>
        <div class="card comment">
            <div class="comment__header">
                <strong><?= e($commentaire->getAuteur()) ?></strong>
                <span class="muted"><?= e(format_date($commentaire->getDateDePublication(), 'd/m/Y H:i')) ?></span>
                <?php if ($commentaire->isDeletableBy(Auth::id(), Auth::role())): ?>
                    <form method="post" action="<?= e(url('/commentaires/' . $commentaire->getId() . '/delete')) ?>" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="link link--danger">Supprimer</button>
                    </form>
                <?php endif; ?>
            </div>
            <p><?= nl2br(e($commentaire->getContenu())) ?></p>
        </div>
    <?php endforeach; ?>

    <form method="post" action="<?= e(url('/posts/' . $post->getId() . '/commentaires')) ?>" class="form card">
        <?= csrf_field() ?>
        <label>Ajouter un commentaire
            <textarea name="contenu" rows="3" maxlength="<?= Commentaire::CONTENU_MAX ?>" required></textarea>
        </label>
        <button type="submit" class="btn btn--primary">Publier</button>
    </form>
</section>
