<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion administrateur - Ludik & Serious</title>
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
            <div class="card-icon orange">⚙</div>
            <h1>Espace <span class="gradient-text">Administration</span></h1>
            <p class="subtitle">Réservé aux comptes administrateurs</p>
            <div class="decorative-line"></div>

            <?php /* Variables envoyées par AdminController::login() : $erreurs, $identifiant, $csrfToken */ ?>
            <?php foreach ($erreurs as $erreur): ?>
                <div class="error"><?= htmlspecialchars($erreur) ?></div>
            <?php endforeach; ?>

            <!-- Le formulaire est envoyé à index.php, qui appelle AdminController::login() -->
            <form action="index.php?controller=admin&action=login" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="form-group">
                    <label for="identifiant">Identifiant (nom.prenom) :</label>
                    <input type="text" id="identifiant" name="identifiant" placeholder="admin.ludik" required
                           autocomplete="username" value="<?= htmlspecialchars($identifiant) ?>">
                </div>

                <div class="form-group">
                    <label for="mdp">Mot de passe :</label>
                    <input type="password" id="mdp" name="mdp" placeholder="••••••••" required autocomplete="current-password">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Accéder au panneau <span class="btn-arrow">→</span></button>
            </form>
        </section>
    </main>

    <footer>
        <p>© <?= date('Y') ?> - Ludik & Serious - Tous droits réservés</p>
    </footer>

</body>
</html>
