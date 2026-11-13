<?php

use App\Core\View;

/** @var \App\Model\Projet $projet */
/** @var \App\Model\User[] $membres */
/** @var \App\Model\Post[] $posts */
?>
<p><a href="<?= e(url('/projets')) ?>">← Tous les projets</a></p>

<section class="card">
    <h1><?= e($projet->getTitre()) ?></h1>
    <p><?= e($projet->getDescription()) ?></p>
    <p class="muted">
        Équipe : <strong><?= e($projet->getEquipe() ?? '—') ?></strong>
        · Membres prévus : <strong><?= $projet->getNbMembres() ?></strong>
    </p>
</section>

<div class="columns">
    <section>
        <h2>Posts du projet</h2>
        <?php if ($posts === []): ?>
            <p class="muted">Aucun post pour ce projet.</p>
        <?php endif; ?>
        <div class="post-list">
            <?php foreach ($posts as $post): ?>
                <?= View::partial('partials/post_card', ['post' => $post]) ?>
            <?php endforeach; ?>
        </div>
    </section>

    <aside>
        <h2>Membres (<?= count($membres) ?>)</h2>
        <ul class="ranking card">
            <?php foreach ($membres as $membre): ?>
                <li>
                    <?= e($membre->getFullName()) ?>
                    <span class="muted"><?= e($membre->getRole()->label()) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>
</div>
