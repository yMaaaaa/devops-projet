<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte - Ludik & Serious</title>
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
            <h1>Créer un compte</h1>
            <p class="subtitle">Rejoignez la plateforme Ludik & Serious</p>
            <div class="decorative-line"></div>

            <?php /* Variables envoyées par UserController::register() : $erreurs, $valeurs, $csrfToken */ ?>
            <?php foreach ($erreurs as $erreur): ?>
                <div class="error"><?= htmlspecialchars($erreur) ?></div>
            <?php endforeach; ?>

            <form action="index.php?controller=user&action=register" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input type="text" id="nom" name="nom" required maxlength="30" autocomplete="family-name"
                           value="<?= htmlspecialchars($valeurs['nom']) ?>">
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input type="text" id="prenom" name="prenom" required maxlength="30" autocomplete="given-name"
                           value="<?= htmlspecialchars($valeurs['prenom']) ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" required maxlength="100" autocomplete="email"
                           value="<?= htmlspecialchars($valeurs['email']) ?>">
                </div>

                <div class="form-group">
                    <label for="mdp">Mot de passe (8 caractères minimum) :</label>
                    <input type="password" id="mdp" name="mdp" required minlength="8" autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="mdp_confirmation">Confirmer le mot de passe :</label>
                    <input type="password" id="mdp_confirmation" name="mdp_confirmation" required minlength="8" autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Créer mon compte <span class="btn-arrow">→</span></button>
            </form>

            <div class="back-link">
                Votre identifiant sera <strong>nom.prenom</strong><br>
                <a href="index.php?controller=user&action=login">J'ai déjà un compte</a>
            </div>
        </section>
    </main>

    <footer>
        <p>© <?= date('Y') ?> - Ludik & Serious - Tous droits réservés</p>
    </footer>

</body>
</html>
