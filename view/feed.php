<<<<<<< HEAD

<?php
/**
 * Page publique : fil d'actualité Ludik & Serious.
 *
 * Variables envoyées par HomeController::index() :
 *   $posts (tableau de Post), $erreur (string ou null)
=======
<?php
/**
 * Fil d'actualité : uniquement les posts de l'utilisateur connecté (accessible après connexion).
 * Variables envoyées par HomeController::feed() :
 *   $posts (tableau de Post de l'utilisateur connecté), $erreur (string ou null),
 *   $utilisateurConnecte (User), $csrfToken
>>>>>>> origin/main
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez les publications de Ludik & Serious.">
    <title>Actualités - Ludik & Serious</title>
<<<<<<< HEAD

    <style>
        :root {
            --primary-blue: #0B2545;
            --accent-teal: #00B4D8;
            --accent-mint: #16DB93;
            --accent-orange: #F29E38;
            --bg-dark: #07172D;
            --text-white: #F8FAFC;
            --text-muted: #A8B8CC;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-dark);
            color: var(--text-white);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* BACKGROUND GALACTIQUE */

        .background {
            position: fixed;
            inset: 0;
            z-index: -2;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 20% 30%, rgba(0,180,216,0.13), transparent 35%),
                radial-gradient(ellipse at 80% 70%, rgba(22,219,147,0.09), transparent 35%),
                linear-gradient(135deg, #07172D, #0B2545 55%, #08182D);
        }

        .stars {
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(2px 2px at 10% 20%, white 50%, transparent 100%),
                radial-gradient(1px 1px at 25% 70%, white 50%, transparent 100%),
                radial-gradient(2px 2px at 45% 15%, white 50%, transparent 100%),
                radial-gradient(1px 1px at 60% 45%, white 50%, transparent 100%),
                radial-gradient(2px 2px at 75% 25%, white 50%, transparent 100%),
                radial-gradient(1px 1px at 90% 65%, white 50%, transparent 100%),
                radial-gradient(2px 2px at 35% 90%, white 50%, transparent 100%);
            background-size: 350px 350px;
            opacity: 0.35;
            animation: starsMove 90s linear infinite;
        }

        @keyframes starsMove {
            from { transform: translateY(0); }
            to { transform: translateY(-350px); }
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .orb-one {
            width: 500px;
            height: 500px;
            top: -200px;
            left: -150px;
            background: radial-gradient(circle, rgba(0,180,216,0.17), transparent 70%);
        }

        .orb-two {
            width: 600px;
            height: 600px;
            bottom: -300px;
            right: -200px;
            background: radial-gradient(circle, rgba(22,219,147,0.12), transparent 70%);
        }

        .orb-three {
            width: 250px;
            height: 250px;
            top: 35%;
            right: 5%;
            border: 1px solid rgba(0,180,216,0.12);
            box-shadow: 0 0 70px rgba(0,180,216,0.06);
        }

        /* HEADER */

        header {
            width: 100%;
            padding: 1.5rem 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(7,23,45,0.55);
            backdrop-filter: blur(15px);
            position: relative;
            z-index: 10;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--accent-teal), var(--accent-mint));
            color: var(--primary-blue);
            font-size: 1.3rem;
            font-weight: 800;
        }

        .logo span {
            color: var(--accent-teal);
        }

        .header-label {
            color: var(--text-muted);
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }


        
        /* CONTENU PRINCIPAL */

        main {
            flex: 1;
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
            padding: 5rem 2rem;
            position: relative;
            z-index: 2;
        }

        .page-intro {
            margin-bottom: 3rem;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 0.65rem 1.2rem;
            border-radius: 50px;
            background: rgba(0,180,216,0.08);
            border: 1px solid rgba(0,180,216,0.22);
            color: #83DFF0;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            margin-bottom: 1.5rem;
        }

        .label-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--accent-mint);
            box-shadow: 0 0 12px var(--accent-mint);
        }

        .page-intro h1 {
            font-size: clamp(2.3rem, 5vw, 3.8rem);
            letter-spacing: -1.5px;
            margin-bottom: 1rem;
        }

        .page-intro h1 span {
            background: linear-gradient(90deg, var(--accent-teal), var(--accent-mint));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .page-intro p {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.8;
            max-width: 650px;
        }

        .decorative-line {
            width: 60px;
            height: 3px;
            border-radius: 50px;
            background: linear-gradient(90deg, var(--accent-teal), var(--accent-mint), var(--accent-orange));
            margin-top: 1.7rem;
        }

        /* ERREURS */

        .alert-error {
            padding: 1.2rem 1.5rem;
            margin-bottom: 2rem;
            border-radius: 16px;
            background: rgba(220,53,69,0.12);
            border: 1px solid rgba(220,53,69,0.3);
            color: #FFB7BE;
            line-height: 1.6;
        }

        /* CARTES DES POSTS */

        .posts-list {
            display: flex;
            flex-direction: column;
            gap: 1.4rem;
        }

        .post-card {
            position: relative;
            padding: 2rem 2.2rem;
            background: rgba(15,43,75,0.58);
            border: 1px solid rgba(0,180,216,0.15);
            border-left: 4px solid var(--accent-teal);
            border-radius: 22px;
            backdrop-filter: blur(15px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.12);
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .post-card:hover {
            transform: translateY(-4px);
            border-color: rgba(0,180,216,0.4);
            box-shadow: 0 18px 45px rgba(0,0,0,0.2);
        }

        .post-project {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.5rem 0.9rem;
            border-radius: 50px;
            background: rgba(22,219,147,0.08);
            border: 1px solid rgba(22,219,147,0.2);
            color: var(--accent-mint);
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 1.2rem;
        }

        .post-card h2 {
            color: var(--text-white);
            font-size: 1.55rem;
            line-height: 1.4;
            margin-bottom: 1rem;
        }

        .post-description {
            color: var(--text-muted);
            font-size: 0.98rem;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .post-divider {
            height: 1px;
            background: rgba(255,255,255,0.08);
            margin: 1.5rem 0 1.2rem;
        }

        .post-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            color: rgba(255,255,255,0.5);
            font-size: 0.83rem;
        }

        .post-author {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #C8D7E8;
            font-weight: 600;
        }

        .author-avatar {
            width: 34px;
            height: 34px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(0,180,216,0.25), rgba(22,219,147,0.2));
            border: 1px solid rgba(0,180,216,0.2);
            color: var(--accent-teal);
            font-weight: 700;
        }

        .post-date {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        /* AUCUN POST */

        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            background: rgba(15,43,75,0.5);
            border: 1px solid rgba(0,180,216,0.15);
            border-radius: 25px;
            backdrop-filter: blur(15px);
        }

        .empty-icon {
            width: 80px;
            height: 80px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 1.5rem;
            border-radius: 25px;
            background: rgba(0,180,216,0.1);
            border: 1px solid rgba(0,180,216,0.2);
            font-size: 2rem;
            color: var(--accent-teal);
        }

        .empty-state h2 {
            font-size: 1.5rem;
            margin-bottom: 0.8rem;
        }

        .empty-state p {
            color: var(--text-muted);
            line-height: 1.7;
        }

        /* FOOTER */

        footer {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 1.5rem;
            color: rgba(255,255,255,0.4);
            font-size: 0.8rem;
            border-top: 1px solid rgba(255,255,255,0.07);
            background: rgba(7,23,45,0.4);
        }

        /* RESPONSIVE */

        @media (max-width: 650px) {
            header {
                padding: 1.2rem 5%;
            }

            .logo {
                font-size: 1.05rem;
                gap: 8px;
            }

            .logo-icon {
                width: 36px;
                height: 36px;
            }

            .header-label {
                font-size: 0.7rem;
            }

            main {
                padding: 3.5rem 5%;
            }

            .post-card {
                padding: 1.5rem;
                border-radius: 18px;
            }

            .post-card h2 {
                font-size: 1.3rem;
            }

            .post-meta {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-intro h1 {
                letter-spacing: -1px;
            }

            .orb-three {
                right: -150px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>


<body>

    <!-- BACKGROUND GALACTIQUE -->

=======
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <!-- BACKGROUND GALACTIQUE -->
>>>>>>> origin/main
    <div class="background">
        <div class="stars"></div>
        <div class="orb orb-one"></div>
        <div class="orb orb-two"></div>
        <div class="orb orb-three"></div>
    </div>

    <!-- HEADER -->
<<<<<<< HEAD

    <header>
        <div class="logo">
            <div class="logo-icon">L</div>
            <div>
                Ludik <span>&</span> Serious
            </div>
        </div>

        <div class="header-label">
            Fil d'actualité
=======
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
>>>>>>> origin/main
        </div>
    </header>

    <!-- CONTENU PRINCIPAL -->
<<<<<<< HEAD

    <main>

        <section class="page-intro">

            <div class="hero-label">
                <span class="label-dot"></span>
                ACTUALITÉS DE LA PLATEFORME
            </div>

            <h1>
                Découvrez nos
                <span>publications.</span>
            </h1>

            <p>
                Retrouvez ici les dernières publications de Ludik & Serious.
                Explorez les projets, les idées et les initiatives autour
                des enjeux et des opportunités du numérique.
            </p>

            <div class="decorative-line"></div>

        </section>

        <!-- AFFICHAGE DES ERREURS -->

        <?php if ($erreur !== null): ?>

            <div class="alert-error">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endif; ?>

        <!-- LISTE DES POSTS -->

        <?php if (!empty($posts)): ?>

            <section class="posts-list">

                <?php foreach ($posts as $post): ?>

                    <?php
                    $auteur = $post->getUser()->getPrenom() . ' ' . $post->getUser()->getNom();
                    $initiale = mb_strtoupper(mb_substr($post->getUser()->getPrenom(), 0, 1));
                    ?>

                    <article class="post-card">

                        <div class="post-project">
                            ✦
                            <?= htmlspecialchars($post->getProjet(), ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <h2>
                            <?= htmlspecialchars($post->getTitre(), ENT_QUOTES, 'UTF-8') ?>
                        </h2>

                        <?php if ($post->getDescription() !== null && $post->getDescription() !== ''): ?>

                            <p class="post-description">
                                <?= nl2br(htmlspecialchars($post->getDescription(), ENT_QUOTES, 'UTF-8')) ?>
                            </p>

=======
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
>>>>>>> origin/main
                        <?php endif; ?>

                        <div class="post-divider"></div>

                        <div class="post-meta">
<<<<<<< HEAD

                            <div class="post-author">

                                <div class="author-avatar">
                                    <?= htmlspecialchars($initiale, ENT_QUOTES, 'UTF-8') ?>
                                </div>

                                <span>
                                    <?= htmlspecialchars($auteur, ENT_QUOTES, 'UTF-8') ?>
                                </span>

                            </div>

=======
                            <div class="post-author">
                                <div class="author-avatar"><?= htmlspecialchars($initiale) ?></div>
                                <span><?= htmlspecialchars($auteur) ?></span>
                            </div>
>>>>>>> origin/main
                            <div class="post-date">
                                <span>◷</span>
                                <?= $post->getDateDePublication()->format('d/m/Y à H:i') ?>
                            </div>
<<<<<<< HEAD

                        </div>

                    </article>

                <?php endforeach; ?>

            </section>

        <?php elseif ($erreur === null): ?>

            <section class="empty-state">

                <div class="empty-icon">
                    ✦
                </div>

                <h2>
                    Aucun post pour le moment
                </h2>

                <p>
                    Les publications apparaîtront ici dès qu'un premier
                    post sera ajouté à la plateforme.
                    <br>
                    Revenez découvrir les prochaines actualités !
                </p>

            </section>

=======
                        </div>

                        <?php /* Bouton visible uniquement par l'auteur du post */ ?>
                        <?php if ($post->getUser()->getId() === $utilisateurConnecte->getId()): ?>
                            <form method="post" action="index.php?controller=post&action=delete" class="form-supprimer"
                                  onsubmit="return confirm('Supprimer définitivement ce post ?');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                <input type="hidden" name="id" value="<?= $post->getId() ?>">
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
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
>>>>>>> origin/main
        <?php endif; ?>

    </main>

    <!-- FOOTER -->
<<<<<<< HEAD

    <footer>
        <p>
            © <?= date('Y') ?> - Ludik & Serious - Tous droits réservés
        </p>
=======
    <footer>
        <p>© <?= date('Y') ?> - Ludik & Serious - Tous droits réservés</p>
>>>>>>> origin/main
    </footer>

</body>
</html>
