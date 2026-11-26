<?php
/**
 * Panneau administrateur.
 * Variables envoyées par AdminController::afficherPanel() :
 *   $message (string ou null), $formulaireOuvert ('compte', 'projet' ou null), $roles (tableau de Role),
 *   $erreursCompte, $valeursCompte, $erreursProjet, $valeursProjet,
 *   $utilisateurConnecte (User), $csrfToken
 *
 * Les deux formulaires sont cachés (attribut hidden) et s'affichent sur cette même page
 * quand on clique sur leur bouton. En cas d'erreur, le contrôleur rouvre le bon formulaire.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panneau administrateur - Ludik & Serious</title>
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
            <span class="welcome">Connecté en tant que <strong><?= htmlspecialchars($utilisateurConnecte->getIdentifiant()) ?></strong></span>
            <a href="index.php?controller=home&action=feed" class="btn btn-secondary btn-small">Mes publications</a>
            <form method="post" action="index.php?controller=user&action=logout">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <button type="submit" class="btn btn-secondary btn-small">Se déconnecter</button>
            </form>
        </div>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <main>

        <section class="page-intro">
            <div class="hero-label orange">
                <span class="label-dot"></span>
                Panneau administrateur
            </div>

            <h1>Espace <span>Administration.</span></h1>

            <p>Gérez les comptes et les projets de la plateforme Ludik & Serious.</p>

            <div class="decorative-line"></div>
        </section>

        <?php if ($message !== null): ?>
            <div class="success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="admin-actions">
            <button type="button" class="btn btn-toggle" data-cible="form-compte"
                    aria-controls="form-compte" aria-expanded="<?= $formulaireOuvert === 'compte' ? 'true' : 'false' ?>">
                <span class="toggle-icon">＋</span> Création de compte
            </button>
            <button type="button" class="btn btn-toggle" data-cible="form-projet"
                    aria-controls="form-projet" aria-expanded="<?= $formulaireOuvert === 'projet' ? 'true' : 'false' ?>">
                <span class="toggle-icon">＋</span> Création de projet
            </button>
        </div>

        <!-- Formulaire de création de compte (caché par défaut) -->
        <section id="form-compte" class="panel-card" <?= $formulaireOuvert === 'compte' ? '' : 'hidden' ?>>
            <h2>Créer un compte</h2>

            <?php foreach ($erreursCompte as $erreur): ?>
                <div class="error"><?= htmlspecialchars($erreur) ?></div>
            <?php endforeach; ?>

            <form action="index.php?controller=admin&action=createUser" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input type="text" id="nom" name="nom" required maxlength="30" autocomplete="off"
                           value="<?= htmlspecialchars($valeursCompte['nom']) ?>">
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input type="text" id="prenom" name="prenom" required maxlength="30" autocomplete="off"
                           value="<?= htmlspecialchars($valeursCompte['prenom']) ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" required maxlength="100" autocomplete="off"
                           value="<?= htmlspecialchars($valeursCompte['email']) ?>">
                </div>

                <div class="form-group">
                    <label for="role">Rôle :</label>
                    <select id="role" name="role" required>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= htmlspecialchars($role->value) ?>"
                                <?= $role->value === $valeursCompte['role'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($role->value) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="mdp">Mot de passe (8 caractères minimum) :</label>
                    <input type="password" id="mdp" name="mdp" required minlength="8" autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="mdp_confirmation">Confirmer le mot de passe :</label>
                    <input type="password" id="mdp_confirmation" name="mdp_confirmation" required minlength="8" autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Créer le compte <span class="btn-arrow">→</span></button>
            </form>
        </section>

        <!-- Formulaire de création de projet (caché par défaut) -->
        <section id="form-projet" class="panel-card" <?= $formulaireOuvert === 'projet' ? '' : 'hidden' ?>>
            <h2>Créer un projet</h2>

            <?php foreach ($erreursProjet as $erreur): ?>
                <div class="error"><?= htmlspecialchars($erreur) ?></div>
            <?php endforeach; ?>

            <form action="index.php?controller=admin&action=createProjet" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="form-group">
                    <label for="titre">Titre du projet (max 50 caractères) :</label>
                    <input type="text" id="titre" name="titre" required maxlength="50"
                           value="<?= htmlspecialchars($valeursProjet['titre']) ?>">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Créer le projet <span class="btn-arrow">→</span></button>
            </form>
        </section>

    </main>

    <!-- FOOTER -->
    <footer>
        <p>© <?= date('Y') ?> - Ludik & Serious - Tous droits réservés</p>
    </footer>

    <script>
        // Chaque bouton affiche son formulaire et cache l'autre ; re-cliquer le referme.
        const boutons = document.querySelectorAll('.btn-toggle');
        boutons.forEach(function (bouton) {
            bouton.addEventListener('click', function () {
                const cible = document.getElementById(bouton.dataset.cible);
                const ouvrir = cible.hidden;

                boutons.forEach(function (autre) {
                    document.getElementById(autre.dataset.cible).hidden = true;
                    autre.setAttribute('aria-expanded', 'false');
                });

                if (ouvrir) {
                    cible.hidden = false;
                    bouton.setAttribute('aria-expanded', 'true');
                    const premierChamp = cible.querySelector('input:not([type="hidden"]), select');
                    if (premierChamp) premierChamp.focus();
                }
            });
        });
    </script>
</body>
</html>
