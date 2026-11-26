<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Ludik & Serious</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="background">
        <div class="stars"></div>
        <div class="orb orb-one"></div>
        <div class="orb orb-two"></div>
        <div class="orb orb-three"></div>
    </div>

    <header>
        <a href="index.php" class="logo">
            <div class="logo-icon">L</div>
            <div>Ludik <span>&</span> Serious</div>
        </a>
        <a href="index.php" class="btn btn-secondary btn-small">← Retour à l'accueil</a>
    </header>

    <main class="centered">
        <section class="auth-card">
            <div class="card-icon">✦</div>
            <h1>Connexion</h1>
            <p class="subtitle">Connexion à votre espace</p>
            <div class="decorative-line"></div>

            <?php /* Variables envoyées par UserController::login() : $erreurs, $identifiant, $csrfToken */ ?>
            <?php foreach ($erreurs as $erreur): ?>
                <div class="error"><?= htmlspecialchars($erreur) ?></div>
            <?php endforeach; ?>

            <!-- Le formulaire est envoyé à index.php, qui appelle UserController::login() -->
            <form action="index.php?controller=user&action=login" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="form-group">
                    <label for="identifiant">Identifiant (nom.prenom) :</label>
                    <input type="text" id="identifiant" name="identifiant" placeholder="dupont.jean" required
                           autocomplete="username" value="<?= htmlspecialchars($identifiant) ?>">
                </div>

                <div class="form-group">
                    <label for="mdp">Mot de passe :</label>
                    <input type="password" id="mdp" name="mdp" placeholder="••••••••" required autocomplete="current-password">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Se connecter <span class="btn-arrow">→</span></button>
            </form>

            <div class="back-link">
                Pas encore de compte ? <a href="index.php?controller=user&action=register">Créer un compte</a>
            </div>
        </section>
    </main>

    <footer>
        <p>© <?= date('Y') ?> - Ludik & Serious - Tous droits réservés</p>
    </footer>

</body>
</html>
