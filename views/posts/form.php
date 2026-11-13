<?php

use App\Model\Post;

/** @var Post $post */
/** @var string $action */
/** @var array<string,string> $errors */
/** @var string $title */
/** @var \App\Model\Projet[] $projets */

$error = static fn (string $name): string => isset($errors[$name])
    ? '<small class="field-error">' . e($errors[$name]) . '</small>'
    : '';
$cancelUrl = $post->getId() === null ? '/posts' : '/posts/' . $post->getId();
?>
<section class="card narrow">
    <h1><?= e($title) ?></h1>

    <form method="post" action="<?= e(url($action)) ?>" class="form">
        <?= csrf_field() ?>

        <label>Titre <span class="muted">(<?= Post::TITRE_MAX ?> caractères max.)</span>
            <input type="text" name="titre" maxlength="<?= Post::TITRE_MAX ?>" value="<?= e($post->getTitre()) ?>" required>
            <?= $error('titre') ?>
        </label>

        <label>Projet
            <select name="projet" required>
                <option value="">— Choisir un projet —</option>
                <?php foreach ($projets as $projet): ?>
                    <option value="<?= $projet->getId() ?>" <?= $projet->getId() === $post->getProjetId() ? 'selected' : '' ?>>
                        <?= e($projet->getTitre()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $error('projet') ?>
        </label>

        <label>Description <span class="muted">(<?= Post::DESCRIPTION_MAX ?> caractères max.)</span>
            <textarea name="description" rows="3" maxlength="<?= Post::DESCRIPTION_MAX ?>"><?= e($post->getDescription()) ?></textarea>
            <?= $error('description') ?>
        </label>

        <div class="form__actions">
            <a class="btn" href="<?= e(url($cancelUrl)) ?>">Annuler</a>
            <button type="submit" class="btn btn--primary">Enregistrer</button>
        </div>
    </form>
</section>
