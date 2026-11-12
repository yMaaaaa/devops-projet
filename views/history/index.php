<?php
/**
 * views/history/index.php
 * @var \App\Models\HistoryEntry[] $timeline
 */
$titre = 'Historique';
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
?>

    <main class="page-shell">
        <section class="timeline">
            <h1>Historique</h1>
            <?php if ($timeline): ?>
                <?php foreach ($timeline as $item): ?>
                    <article class="timeline-item">
                        <div class="meta-row">
                            <strong><?= e($item->getTypeLabel()) ?></strong>
                            <span><?= formatDate($item->getCreatedAt()) ?></span>
                        </div>
                        <p><strong><?= e($item->getUsername()) ?></strong> · <?= e($item->getLabel()) ?></p>
                        <p class="post-body"><?= e($item->getContent()) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">Aucun historique pour le moment.</p>
            <?php endif; ?>
        </section>
    </main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
