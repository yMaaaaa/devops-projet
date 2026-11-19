<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte - Ludik & Serious</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-card {
            background: white;
            padding: 2.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 400px;
            border-top: 5px solid var(--accent-teal);
            border-bottom: 4px solid var(--accent-orange);
            box-sizing: border-box;
        }

        .login-card h2 {
            margin-top: 0;
            color: var(--primary-blue);
            text-align: center;
            font-size: 1.8rem;
        }

        .login-card p.subtitle {
            text-align: center;
            color: var(--accent-teal);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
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

        .form-group input {
            width: 100%;
            padding: 0.75rem;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent-teal);
        }

        .btn {
            display: block;
            width: 100%;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
            box-sizing: border-box;
            margin-top: 1.5rem;
        }

        .btn-primary {
            background-color: var(--accent-mint);
            color: var(--primary-blue);
        }

        .btn-primary:hover {
            background-color: #12b076;
            transform: translateY(-1px);
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 0.75rem;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            text-align: center;
            border: 1px solid #f5c6cb;
        }

        .back-link {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.85rem;
        }

        .back-link a {
            color: var(--primary-blue);
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Ludik & Serious</h2>
    <p class="subtitle">Créer un compte</p>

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

        <button type="submit" class="btn btn-primary">Créer mon compte</button>
    </form>

    <div class="back-link">
        Votre identifiant sera <strong>nom.prenom</strong><br>
        <a href="index.php?controller=user&action=login">J'ai déjà un compte</a>
        · <a href="index.php">← Retour à l'accueil</a>
    </div>
</div>

</body>
</html>
