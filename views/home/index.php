<?php

use App\Core\View;

/** @var array<string,int> $stats */
/** @var \App\Model\Post[] $latestPosts */
/** @var \App\Model\Projet[] $projets */
/** @var array<int,int> $postsParProjet */
?>
<div class="home-layout">
    <!-- Barre de navigation verticale -->
    <aside class="sidenav" aria-label="Statistiques et projets">
        <section class="sidenav__section">
            <h2 class="sidenav__title">En chiffres</h2>
            <ul class="sidenav__stats">
                <?php foreach ($stats as $label => $value): ?>
                    <li class="sidenav__stat">
                        <span><?= e($label) ?></span>
                        <strong><?= (int) $value ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <nav class="sidenav__section">
            <h2 class="sidenav__title">Projets</h2>
            <ul class="sidenav__links">
                <li>
                    <a href="<?= e(url('/posts')) ?>">
                        <span>Tous les posts</span>
                        <span class="sidenav__badge"><?= (int) ($stats['Posts'] ?? 0) ?></span>
                    </a>
                </li>
                <?php foreach ($projets as $projet): ?>
                    <li>
                        <a href="<?= e(url('/posts?projet=' . $projet->getId())) ?>" title="<?= e($projet->getEquipe()) ?>">
                            <span><?= e($projet->getTitre()) ?></span>
                            <span class="sidenav__badge"><?= $postsParProjet[$projet->getId()] ?? 0 ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php if ($projets === []): ?>
                <p class="muted">Aucun projet.</p>
            <?php endif; ?>
        </nav>
    </aside>

    <div class="home-main">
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
            <div class="grid">
                <?php foreach ($latestPosts as $post): ?>
                    <?= View::partial('partials/post_card', ['post' => $post]) ?>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</div>
