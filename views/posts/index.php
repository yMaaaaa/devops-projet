<?php

use App\Core\View;

/** @var \App\Model\Post[] $posts */
/** @var \App\Model\Projet[] $projets */
/** @var array{q:string, projet:string, sort:string} $filters */
/** @var \App\Model\Projet|null $projetActif */

$createUrl = '/posts/create' . ($projetActif ? '?projet=' . $projetActif->getId() : '');
?>
<div class="page-header">
    <h1>
        <?= $projetActif ? 'Posts · ' . e($projetActif->getTitre()) : 'Tous les posts' ?>
        <span class="muted">(<?= count($posts) ?>)</span>
    </h1>
    <a class="btn btn--primary" href="<?= e(url($createUrl)) ?>">+ Nouveau post</a>
</div>

<?php if ($projetActif): ?>
    <p class="filter-banner">
        Filtré sur le projet <strong><?= e($projetActif->getTitre()) ?></strong>
        <?php if ($projetActif->getEquipe()): ?>· <?= e($projetActif->getEquipe()) ?><?php endif; ?>
        — <a href="<?= e(url('/posts')) ?>">voir tous les posts</a>
    </p>
<?php endif; ?>

<form method="get" action="<?= e(url('/posts')) ?>" class="filters card">
    <input type="search" name="q" placeholder="Rechercher…" value="<?= e($filters['q']) ?>">

    <select name="projet">
        <option value="">Tous les projets</option>
        <?php foreach ($projets as $projet): ?>
            <option value="<?= $projet->getId() ?>" <?= $filters['projet'] === (string) $projet->getId() ? 'selected' : '' ?>>
                <?= e($projet->getTitre()) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="sort">
        <option value="recent" <?= $filters['sort'] === 'recent' ? 'selected' : '' ?>>Plus récents</option>
        <option value="oldest" <?= $filters['sort'] === 'oldest' ? 'selected' : '' ?>>Plus anciens</option>
        <option value="commentes" <?= $filters['sort'] === 'commentes' ? 'selected' : '' ?>>Plus commentés</option>
    </select>

    <button type="submit" class="btn">Filtrer</button>
</form>

<?php if ($posts === []): ?>
    <p class="muted">Aucun post ne correspond à ces critères.</p>
<?php endif; ?>

<div class="post-list">
    <?php foreach ($posts as $post): ?>
        <?= View::partial('partials/post_card', ['post' => $post]) ?>
    <?php endforeach; ?>
</div>
