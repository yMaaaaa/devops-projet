<?php
/** @var string $login */
/** @var string|null $error */
?>
<section class="auth card">
    <img class="auth__logo" src="<?= e(url('/assets/img/ludik-serious-mark.svg')) ?>" alt="Ludik Serious">
    <h1>Connexion</h1>

    <?php if ($error): ?>
        <div class="alert alert--error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/login')) ?>" class="form">
        <?= csrf_field() ?>
        <label>Identifiant
            <input type="text" name="login" value="<?= e($login) ?>" placeholder="nom.prenom"
                   autocomplete="username" required autofocus>
            <small class="muted">Format : nom.prenom (ex : dupont.jean)</small>
        </label>
        <label>Mot de passe
            <input type="password" name="password" autocomplete="current-password" required>
        </label>
        <button type="submit" class="btn btn--primary">Se connecter</button>
    </form>

    <p class="muted">Pas encore de compte ? <a href="<?= e(url('/register')) ?>">Créer un compte</a></p>
</section>
