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
    <style>
        :root {
            --primary-blue: #0B2545;
            --accent-teal: #00B4D8;
            --accent-mint: #16DB93;
            --accent-orange: #F29E38;
            --bg-color: #F8F9FA;
            --text-color: #333333;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
        }

        header {
            background-color: var(--primary-blue);
            color: white;
            padding: 2rem;
            text-align: center;
            border-bottom: 4px solid var(--accent-orange);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        header h1 {
            margin: 0 0 0.5rem 0;
            font-size: 2.2rem;
        }

        header p {
            margin: 0 0 1.2rem 0;
            color: var(--accent-mint);
            font-size: 1.1rem;
        }

        .user-actions {
            display: flex;
            justify-content: center;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .user-actions form {
            margin: 0;
        }

        .container {
            max-width: 600px;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
        }

        h2 {
            color: var(--primary-blue);
            border-bottom: 2px solid var(--accent-teal);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .admin-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .admin-actions .btn {
            flex: 1 1 200px;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.2rem;
            font-size: 1rem;
            font-weight: 600;
            font-family: inherit;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s ease;
            box-sizing: border-box;
        }

        .btn-primary {
            background-color: var(--accent-mint);
            color: var(--primary-blue);
        }

        .btn-primary:hover {
            background-color: #12b076;
        }

        .btn-secondary {
            background-color: transparent;
            color: white;
            border: 2px solid var(--accent-orange);
        }

        .btn-secondary:hover {
            background-color: var(--accent-orange);
        }

        .btn-toggle {
            background-color: white;
            color: var(--primary-blue);
            border: 2px solid var(--accent-teal);
        }

        .btn-toggle:hover,
        .btn-toggle[aria-expanded="true"] {
            background-color: var(--accent-teal);
            color: white;
        }

        .panel-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-top: 5px solid var(--accent-teal);
            border-bottom: 4px solid var(--accent-orange);
        }

        .panel-card h3 {
            margin-top: 0;
            color: var(--primary-blue);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            font-family: inherit;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent-teal);
        }

        .panel-card .btn-primary {
            width: 100%;
            margin-top: 0.5rem;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 0.75rem;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            border: 1px solid #f5c6cb;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 0.75rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            border: 1px solid #c3e6cb;
        }

        footer {
            text-align: center;
            padding: 1rem;
            color: #777;
            font-size: 0.85rem;
            margin-top: 3rem;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <header>
        <h1>Ludik & Serious</h1>
        <p>Panneau administrateur</p>

        <div class="user-actions">
            <span>Connecté en tant que <strong><?= htmlspecialchars($utilisateurConnecte->getIdentifiant()) ?></strong></span>
            <a href="index.php" class="btn btn-secondary">Accueil</a>
            <form method="post" action="index.php?controller=user&action=logout">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <button type="submit" class="btn btn-secondary">Se déconnecter</button>
            </form>
        </div>
    </header>

    <div class="container">
        <h2>Administration</h2>

        <?php if ($message !== null): ?>
            <div class="success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="admin-actions">
            <button type="button" class="btn btn-toggle" data-cible="form-compte"
                    aria-controls="form-compte" aria-expanded="<?= $formulaireOuvert === 'compte' ? 'true' : 'false' ?>">
                Création de compte
            </button>
            <button type="button" class="btn btn-toggle" data-cible="form-projet"
                    aria-controls="form-projet" aria-expanded="<?= $formulaireOuvert === 'projet' ? 'true' : 'false' ?>">
                Création de projet
            </button>
        </div>

        <!-- Formulaire de création de compte (caché par défaut) -->
        <section id="form-compte" class="panel-card" <?= $formulaireOuvert === 'compte' ? '' : 'hidden' ?>>
            <h3>Créer un compte</h3>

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

                <button type="submit" class="btn btn-primary">Créer le compte</button>
            </form>
        </section>

        <!-- Formulaire de création de projet (caché par défaut) -->
        <section id="form-projet" class="panel-card" <?= $formulaireOuvert === 'projet' ? '' : 'hidden' ?>>
            <h3>Créer un projet</h3>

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

                <button type="submit" class="btn btn-primary">Créer le projet</button>
            </form>
        </section>
    </div>

    <footer>
        © 2026 - Ludik&Serious - Tous droits réservés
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
