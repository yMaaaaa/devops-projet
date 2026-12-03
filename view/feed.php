<?php
/**
 * Fil d'actualité : uniquement les posts de l'utilisateur connecté (accessible après connexion).
 * Variables envoyées par HomeController::feed() :
 *   $posts (tableau de Post de l'utilisateur connecté), $erreur (string ou null),
 *   $utilisateurConnecte (User), $csrfToken
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez les publications de Ludik & Serious.">
    <title>Actualités - Ludik & Serious</title>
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
            <span class="welcome">Bienvenue, <strong><?= htmlspecialchars($utilisateurConnecte->getPrenom()) ?></strong> !</span>
            <a href="index.php?controller=post&action=create" class="btn btn-primary btn-small">Créer un post</a>
            <?php if ($utilisateurConnecte->getRole() === Role::ADMINISTRATEUR): ?>
                <a href="index.php?controller=admin&action=panel" class="btn btn-secondary btn-small">Panneau admin</a>
            <?php endif; ?>
            <!-- Déconnexion en POST avec le jeton CSRF (voir UserController::logout) -->
            <form method="post" action="index.php?controller=user&action=logout">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <button type="submit" class="btn btn-secondary btn-small">Se déconnecter</button>
            </form>
        </div>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <main>

        <section class="page-intro">
            <div class="hero-label">
                <span class="label-dot"></span>
                Mon espace
            </div>

            <h1>Mes <span>publications.</span></h1>

            <p>
                Retrouvez ici toutes les publications que vous avez partagées
                sur Ludik & Serious, de la plus récente à la plus ancienne.
            </p>

            <div class="decorative-line"></div>
        </section>

        <!-- AFFICHAGE DES ERREURS -->
        <?php if ($erreur !== null): ?>
            <div class="alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <!-- LISTE DES POSTS -->
        <?php if (!empty($posts)): ?>
            <section class="posts-list">
                <?php foreach ($posts as $post): ?>
                    <?php
                    $auteur   = $post->getUser()->getPrenom() . ' ' . $post->getUser()->getNom();
                    $initiale = mb_strtoupper(mb_substr($post->getUser()->getPrenom(), 0, 1));
                    ?>
                    <article class="post-card">
                        <div class="post-project">✦ <?= htmlspecialchars($post->getProjet()->getTitre()) ?></div>

                        <h2><?= htmlspecialchars($post->getTitre()) ?></h2>

                        <?php if ($post->getDescription() !== null): ?>
                            <p class="post-description"><?= nl2br(htmlspecialchars($post->getDescription())) ?></p>
                        <?php endif; ?>

                        <div class="post-divider"></div>

                        <div class="post-meta">
                            <div class="post-author">
                                <div class="author-avatar"><?= htmlspecialchars($initiale) ?></div>
                                <span><?= htmlspecialchars($auteur) ?></span>
                            </div>
                            <div class="post-date">
                                <span>◷</span>
                                <?= $post->getDateDePublication()->format('d/m/Y à H:i') ?>
                            </div>
                        </div>

                        <?php /* Boutons visibles uniquement par l'auteur du post */ ?>
                        <?php if ($post->getUser()->getId() === $utilisateurConnecte->getId()): ?>
                            <div class="post-actions">
                                <a href="index.php?controller=post&action=edit&id=<?= $post->getId() ?>" class="btn btn-edit">Modifier</a>
                                <form method="post" action="index.php?controller=post&action=delete" class="form-supprimer"
                                      onsubmit="return confirm('Supprimer définitivement ce post ?');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="hidden" name="id" value="<?= $post->getId() ?>">
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php elseif ($erreur === null): ?>
            <section class="empty-state">
                <div class="empty-icon">✎</div>
                <h2>Vous n'avez encore rien publié</h2>
                <p>Vos publications apparaîtront ici dès que vous aurez créé votre premier post.</p>
                <a href="index.php?controller=post&action=create" class="btn btn-primary empty-action">
                    Créer un post <span class="btn-arrow">→</span>
                </a>
            </section>
        <?php endif; ?>

    </main>

    <!-- FOOTER -->
    <footer>
        <p>© <?= date('Y') ?> - Ludik & Serious - Tous droits réservés</p>
    </footer>

</body>
</html>
