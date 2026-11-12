<?php
/**
 * views/auth/login.php (page sans barre de navigation)
 * @var string $error
 */
$titre = 'Connexion';
require __DIR__ . '/../partials/head.php';
?>
    <div class="auth-layout">
        <div class="auth-card">
            <div class="auth-brand">
                <a href="<?= url('/') ?>" aria-label="Retour à l'accueil">
                    <img src="<?= asset('img/ludik-serious-mark.svg') ?>" alt="Logo Ludik & Serious">
                </a>
            </div>

            <h1 style="text-align: center; margin-bottom: 20px;">Connexion</h1>

            <?php if ($error !== ''): ?>
                <div class="alert error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= url('/login') ?>" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <div class="input-row">
                    <label for="username">Identifiant</label>
                    <input id="username" name="username" type="text" value="" required>
                </div>

                <div class="input-row">
                    <label for="password">Mot de passe</label>
                    <input id="password" name="password" type="password" required>
                </div>

                <button type="submit" class="primary-btn" style="width: 100%;">Se connecter</button>
            </form>

            <p style="text-align: center; margin-top: 18px; color: var(--muted);">
                Démo : <strong>demo</strong> / <strong>demo123</strong>
            </p>
        </div>
    </div>
</body>
</html>
