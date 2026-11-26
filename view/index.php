<?php
/**
 * Page d'accueil : fil d'actualité.
 * Variables envoyées par HomeController::index() :
 *   $posts (tableau de Post), $erreur (string ou null),
 *   $utilisateurConnecte (User ou null), $csrfToken
 */
?>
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

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 6px;
            border: 1px solid #f5c6cb;
            margin-bottom: 1rem;
        }

        .empty-state {
            text-align: center;
            color: #777;
            font-style: italic;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }

        .user-actions form {
            margin: 0;
        }

        .form-supprimer {
            margin: 0.75rem 0 0;
            text-align: right;
        }

        .btn-danger {
            background-color: transparent;
            color: #C0392B;
            border: 2px solid #C0392B;
            padding: 0.4rem 0.9rem;
            font-size: 0.85rem;
            font-family: inherit;
        }

        .btn-danger:hover {
            background-color: #C0392B;
            color: white;
        }

        .user-actions button.btn {
            font-family: inherit;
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
        <p>Sensibilisation aux opportunités et aux dangers du numérique</p>

        <div class="user-actions">
            <?php if ($utilisateurConnecte !== null): ?>
                <span>Bienvenue, <strong><?= htmlspecialchars($utilisateurConnecte->getPrenom()) ?></strong> !</span>
                <a href="index.php?controller=post&action=create" class="btn btn-primary">Créer un post</a>
                <?php if ($utilisateurConnecte->getRole() === Role::ADMINISTRATEUR): ?>
                    <a href="index.php?controller=admin&action=panel" class="btn btn-secondary">Panneau admin</a>
                <?php endif; ?>
                <!-- Déconnexion en POST avec le jeton CSRF (voir UserController::logout) -->
                <form method="post" action="index.php?controller=user&action=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <button type="submit" class="btn btn-secondary">Se déconnecter</button>
                </form>
            <?php else: ?>
                <a href="index.php?controller=user&action=login" class="btn btn-primary">Me connecter</a>
                <a href="index.php?controller=admin&action=login" class="btn btn-secondary">Administrateur</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">
        <h2>Fil d'actualité</h2>

        <?php if ($erreur !== null): ?>
            <div class="alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($post->getTitre()) ?></h3>
                    <?php if ($post->getDescription() !== null): ?>
                        <p><?= nl2br(htmlspecialchars($post->getDescription())) ?></p>
                    <?php endif; ?>
                    <small>
                        Publié par <strong><?= htmlspecialchars($post->getUser()->getPrenom() . ' ' . $post->getUser()->getNom()) ?></strong>
                        le <?= $post->getDateDePublication()->format('d/m/Y à H:i') ?>
                        | Projet : <strong><?= htmlspecialchars($post->getProjet()) ?></strong>
                    </small>

                    <?php /* Bouton visible uniquement par l'auteur du post */ ?>
                    <?php if ($utilisateurConnecte !== null && $post->getUser()->getId() === $utilisateurConnecte->getId()): ?>
                        <form method="post" action="index.php?controller=post&action=delete" class="form-supprimer"
                              onsubmit="return confirm('Supprimer définitivement ce post ?');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                            <input type="hidden" name="id" value="<?= $post->getId() ?>">
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php elseif ($erreur === null): ?>
            <div class="empty-state">
                <p>Aucun post n'a encore été publié sur la plateforme.</p>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        © 2026 - Ludik&Serious - Tous droits réservés
    </footer>

</body>
</html>
