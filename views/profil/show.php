<?php
/** @var \App\Model\User $user */
/** @var bool $isGerant */
/** @var \App\Model\Projet[] $projets */
/** @var array{infos?: array<string,string>, password?: array<string,string>} $errors */
/** @var array<string,string> $old */

$error = static fn (string $form, string $name): string => isset($errors[$form][$name])
    ? '<small class="field-error">' . e($errors[$form][$name]) . '</small>'
    : '';
$initiales = mb_strtoupper(mb_substr($user->getPrenom(), 0, 1) . mb_substr($user->getNom(), 0, 1));
?>
<div class="profil">
    <section class="card profil__header">
        <div class="avatar avatar--lg"><?= e($initiales) ?></div>
        <div>
            <h1><?= e($user->getFullName()) ?></h1>
            <p class="muted">
                <span class="tag"><?= e($user->getRole()->label()) ?></span>
                <?= e($user->getProjetTitre() ?? 'Aucun projet') ?>
            </p>
        </div>
    </section>

    <section class="card">
        <h2>Informations</h2>
        <dl class="profil__infos">
            <dt>Identifiant de connexion</dt><dd><code><?= e($user->getLogin()) ?></code></dd>
            <dt>Nom</dt><dd><?= e($user->getNom()) ?></dd>
            <dt>Prénom</dt><dd><?= e($user->getPrenom()) ?></dd>
            <dt>Email</dt><dd><?= e($user->getEmail()) ?></dd>
            <dt>Rôle</dt><dd><?= e($user->getRole()->label()) ?></dd>
            <dt>Projet</dt><dd><?= e($user->getProjetTitre() ?? '—') ?></dd>
        </dl>
    </section>

    <section class="card">
        <h2>Modifier mes informations</h2>
        <?php if (!$isGerant): ?>
            <p class="muted">Vous pouvez modifier votre email. Pour le reste, adressez-vous au gérant.</p>
        <?php endif; ?>

        <form method="post" action="<?= e(url('/profil')) ?>" class="form">
            <?= csrf_field() ?>

            <?php if ($isGerant): ?>
                <div class="form__row">
                    <label>Nom
                        <input type="text" name="nom" maxlength="30" value="<?= e($old['nom']) ?>" required>
                        <?= $error('infos', 'nom') ?>
                    </label>
                    <label>Prénom
                        <input type="text" name="prenom" maxlength="30" value="<?= e($old['prenom']) ?>" required>
                        <?= $error('infos', 'prenom') ?>
                    </label>
                </div>
                <small class="muted">Changer le nom ou le prénom change aussi l'identifiant de connexion.</small>
            <?php endif; ?>

            <label>Email
                <input type="email" name="email" maxlength="100" value="<?= e($old['email']) ?>" autocomplete="email" required>
                <?= $error('infos', 'email') ?>
            </label>

            <?php if ($isGerant): ?>
                <label>Projet
                    <select name="projet">
                        <option value="">— Aucun —</option>
                        <?php foreach ($projets as $projet): ?>
                            <option value="<?= $projet->getId() ?>" <?= $old['projet'] === (string) $projet->getId() ? 'selected' : '' ?>>
                                <?= e($projet->getTitre()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= $error('infos', 'projet') ?>
                </label>
            <?php endif; ?>

            <div class="form__actions">
                <button type="submit" class="btn btn--primary">Enregistrer</button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2>Changer de mot de passe</h2>
        <form method="post" action="<?= e(url('/profil/password')) ?>" class="form">
            <?= csrf_field() ?>
            <label>Mot de passe actuel
                <input type="password" name="current_password" autocomplete="current-password" required>
                <?= $error('password', 'current_password') ?>
            </label>
            <div class="form__row">
                <label>Nouveau mot de passe
                    <input type="password" name="password" minlength="8" autocomplete="new-password" required>
                    <?= $error('password', 'password') ?>
                </label>
                <label>Confirmer
                    <input type="password" name="password_confirm" minlength="8" autocomplete="new-password" required>
                    <?= $error('password', 'password_confirm') ?>
                </label>
            </div>
            <div class="form__actions">
                <button type="submit" class="btn btn--primary">Modifier le mot de passe</button>
            </div>
        </form>
    </section>

    <form method="post" action="<?= e(url('/logout')) ?>" class="profil__logout">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn--danger">Déconnexion</button>
    </form>
</div>
