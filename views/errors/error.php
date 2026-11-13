<?php
/** @var int $code */
/** @var string $message */
/** @var string|null $debug */
?>
<section class="card narrow error-page">
    <p class="error-page__code"><?= (int) $code ?></p>
    <h1><?= e($message) ?></h1>
    <a class="btn" href="<?= e(url('/')) ?>">Retour à l'accueil</a>

    <?php if (!empty($debug)): ?>
        <pre class="debug"><?= e($debug) ?></pre>
    <?php endif; ?>
</section>
