<?php
/**
 * Landing page publique de Ludik & Serious (aucun post affiché ici).
 * Les publications de l'utilisateur sont sur view/feed.php, accessible uniquement après connexion.
 * Variables envoyées par HomeController::index() :
 *   $utilisateurConnecte (User ou null), $csrfToken
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ludik & Serious : sensibilisation aux opportunités et aux dangers du numérique.">
    <title>Ludik & Serious - Accueil</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <!-- BACKGROUND GALACTIQUE -->
    <div class="background">
        <div class="stars"></div>
        <div class="orb orb-one"></div>
        <div class="orb orb-two"></div>
        <div class="orb orb-three"></div>
    </div>

    <!-- HEADER -->
    <header>
        <a href="index.php" class="logo">
            <div class="logo-icon">L</div>
            <div>Ludik <span>&</span> Serious</div>
        </a>

        <div class="header-actions">
            <?php if ($utilisateurConnecte !== null): ?>
                <span class="welcome">Bienvenue, <strong><?= htmlspecialchars($utilisateurConnecte->getPrenom()) ?></strong> !</span>
                <?php if ($utilisateurConnecte->getRole() === Role::ADMINISTRATEUR): ?>
                    <a href="index.php?controller=admin&action=panel" class="btn btn-secondary btn-small">Panneau admin</a>
                <?php endif; ?>
                <!-- Déconnexion en POST avec le jeton CSRF (voir UserController::logout) -->
                <form method="post" action="index.php?controller=user&action=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <button type="submit" class="btn btn-secondary btn-small">Se déconnecter</button>
                </form>
            <?php else: ?>
                <a href="index.php?controller=user&action=login" class="btn btn-primary btn-small">Me connecter</a>
                <a href="index.php?controller=admin&action=login" class="btn btn-secondary btn-small">Administrateur</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <main class="hero">
        <div class="hero-content">

            <div class="hero-label">
                <span class="label-dot"></span>
                Bienvenue sur Ludik & Serious
            </div>

            <div class="decorative-line"></div>

            <h1>
                Comprendre le numérique,
                <span>agir autrement.</span>
            </h1>

            <p class="hero-description">
                Ludik & Serious est une plateforme dédiée à la sensibilisation
                aux opportunités et aux dangers du numérique.
                Découvrez, échangez et développez vos connaissances
                autour des enjeux du monde digital.
            </p>

            <div class="hero-bottom">
                <span>Innovation</span>
                <span>Numérique</span>
                <span>Sensibilisation</span>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <p>© <?= date('Y') ?> - Ludik & Serious - Tous droits réservés</p>
    </footer>

</body>
</html>
