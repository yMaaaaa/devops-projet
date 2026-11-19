<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ludik & Serious</title>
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
            padding: 1.5rem 2rem;
            text-align: center;
            border-bottom: 4px solid var(--accent-orange);
        }

        header h1 {
            margin: 0;
            font-size: 1.8rem;
        }

        header p {
            margin: 0.5rem 0 0;
            color: var(--accent-mint);
            font-size: 0.95rem;
        }

        .container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-left: 5px solid var(--accent-teal);
        }

        .card h3 {
            margin-top: 0;
            color: var(--primary-blue);
        }

        footer {
            text-align: center;
            padding: 1rem;
            color: #777;
            font-size: 0.85rem;
            margin-top: 3rem;
            border-top: 1px solid #ddd;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .btn-primary {
            background-color: var(--accent-mint);
            color: var(--primary-blue);
        }

        .btn-primary:hover {
            background-color: #12b076;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: var(--primary-blue);
            color: white;
        }

        .btn-secondary:hover {
            background-color: #06182c;
            transform: translateY(-1px);
        }

        .btn-accent {
            background-color: var(--accent-orange);
            color: white;
        }

        .btn-accent:hover {
            background-color: #d98628;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <header>
        <h1>Ludik & Serious</h1>
        <p>Sensibilisation aux opportunités et aux dangers du numérique</p>
        <?php if ($utilisateurConnecte !== null): ?>
            <p>Connecté : <?= htmlspecialchars($utilisateurConnecte->getPrenom() . ' ' . $utilisateurConnecte->getNom()) ?></p>
            <form method="post" action="index.php?controller=user&action=logout" style="margin-top: 1rem;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <button type="submit" class="btn btn-accent">Me déconnecter</button>
            </form>
        <?php else: ?>
            <a href="index.php?controller=user&action=login" class="btn btn-primary">Me connecter</a>
        <?php endif; ?>
    </header>

    <div class="container">
        <h2>Fil d'actualité / Publications</h2>

        <?php 
        ?>

        <div class="card">
            <h3>Bienvenue sur l'application !</h3>
            <p>Ceci est un exemple de contenu <code>Post</code> / <code>User</code>.</p>
        </div>
    </div>

    <footer>
        © 2026 - Ludik&Serious - Tous droits réservés
    </footer>

</body>
</html>