<?php
/** @var array<string,string> $old */
/** @var array<string,string> $errors */
/** @var \App\Model\Projet[] $projets */

$field = static fn (string $name): string => e($old[$name] ?? '');
$error = static fn (string $name): string => isset($errors[$name])
    ? '<small class="field-error">' . e($errors[$name]) . '</small>'
    : '';
?>
<section class="auth card">
    <img class="auth__logo" src="<?= e(url('/assets/img/ludik-serious-mark.svg')) ?>" alt="Ludik Serious">
    <h1>Créer un compte</h1>
    <p class="muted">Votre identifiant de connexion sera <strong>nom.prenom</strong>.</p>

    <form method="post" action="<?= e(url('/register')) ?>" class="form">
        <?= csrf_field() ?>
        <div class="form__row">
            <label>Nom
                <input type="text" name="nom" maxlength="30" value="<?= $field('nom') ?>" required>
                <?= $error('nom') ?>
            </label>
            <label>Prénom
                <input type="text" name="prenom" maxlength="30" value="<?= $field('prenom') ?>" required>
                <?= $error('prenom') ?>
            </label>
        </div>
        <label>Email
            <input type="email" name="email" maxlength="100" value="<?= $field('email') ?>" autocomplete="email" required>
            <?= $error('email') ?>
        </label>
        <label>Projet <span class="muted">(facultatif)</span>
            <select name="projet">
                <option value="">— Aucun —</option>
                <?php foreach ($projets as $projet): ?>
                    <option value="<?= $projet->getId() ?>" <?= ($old['projet'] ?? '') === (string) $projet->getId() ? 'selected' : '' ?>>
                        <?= e($projet->getTitre()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $error('projet') ?>
        </label>
        <label>Mot de passe
            <input type="password" name="password" minlength="8" autocomplete="new-password" required>
            <?= $error('password') ?>
        </label>
        <label>Confirmer le mot de passe
            <input type="password" name="password_confirm" minlength="8" autocomplete="new-password" required>
            <?= $error('password_confirm') ?>
        </label>
        <button type="submit" class="btn btn--primary">Créer mon compte</button>
    </form>

    <p class="muted">Déjà inscrit ? <a href="<?= e(url('/login')) ?>">Se connecter</a></p>
</section>
