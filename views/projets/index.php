<?php
/** @var \App\Model\Projet[] $projets */
?>
<div class="page-header">
    <h1>Projets <span class="muted">(<?= count($projets) ?>)</span></h1>
</div>

<?php if ($projets === []): ?>
    <p class="muted">Aucun projet pour le moment.</p>
<?php endif; ?>

<div class="grid">
    <?php foreach ($projets as $projet): ?>
        <article class="card idea-card">
            <h3><a href="<?= e(url('/projets/' . $projet->getId())) ?>"><?= e($projet->getTitre()) ?></a></h3>
            <p class="muted"><?= e($projet->getDescription()) ?></p>
            <footer class="idea-card__footer muted">
                <span><?= e($projet->getEquipe() ?? 'Équipe non définie') ?></span>
                <span>👥 <?= $projet->getNbMembres() ?></span>
            </footer>
        </article>
    <?php endforeach; ?>
</div>
