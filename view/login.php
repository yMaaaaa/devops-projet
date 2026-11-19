<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Ludik & Serious</title>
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
            height: 100vh;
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
    <p class="subtitle">Connexion à votre espace</p>
    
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

        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>

    <div class="back-link">
        <a href="index.php?controller=user&action=register">Créer un compte</a>
        · <a href="index.php">← Retour à l'accueil</a>
    </div>
</div>

</body>
</html>