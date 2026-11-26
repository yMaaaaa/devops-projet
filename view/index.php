<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Ludik & Serious</title>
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
            color: white;
        }

        header p {
            margin: 0 0 1.2rem 0;
            color: var(--accent-mint);
            font-size: 1.1rem;
        }

        .user-actions {
            margin-top: 1rem;
            display: flex;
            justify-content: center;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .container {
            max-width: 800px;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
        }

        h2 {
            color: var(--primary-blue);
            border-bottom: 2px solid var(--accent-teal);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-left: 6px solid var(--accent-teal);
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .card h3 {
            margin-top: 0;
            color: var(--primary-blue);
            font-size: 1.3rem;
        }

        .card p {
            line-height: 1.5;
            color: #555;
            margin-bottom: 1rem;
        }

        .card small {
            display: block;
            font-size: 0.85rem;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 0.75rem;
        }

        .btn {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            font-size: 0.95rem;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s ease;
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
        <a href="./login.php" class="btn btn-primary">Me connecter</a>
    </header>

    <div class="container">
        <h2>Fil d'actualité</h2>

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