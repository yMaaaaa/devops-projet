
<?php
/**
 * Landing page - Ludik & Serious
 * Page d'accueil publique de la plateforme.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ludik & Serious : sensibilisation aux opportunités et aux dangers du numérique.">
    <title>Ludik & Serious - Accueil</title>

    <style>
        :root {
            --primary-blue: #0B2545;
            --accent-teal: #00B4D8;
            --accent-mint: #16DB93;
            --accent-orange: #F29E38;

            --bg-dark: #07172D;
            --bg-card: rgba(15, 43, 75, 0.65);
            --text-white: #F8FAFC;
            --text-muted: #A8B8CC;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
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

        /* =========================
           BACKGROUND GALACTIQUE
        ========================= */

        .background {
            position: fixed;
            inset: 0;
            z-index: -2;
            overflow: hidden;

            background:
                radial-gradient(
                    ellipse at 20% 30%,
                    rgba(0, 180, 216, 0.13),
                    transparent 35%
                ),
                radial-gradient(
                    ellipse at 80% 70%,
                    rgba(22, 219, 147, 0.09),
                    transparent 35%
                ),
                linear-gradient(
                    135deg,
                    #07172D,
                    #0B2545 55%,
                    #08182D
                );
        }

        /* Étoiles */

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
                radial-gradient(2px 2px at 35% 90%, white 50%, transparent 100%),
                radial-gradient(1px 1px at 85% 85%, white 50%, transparent 100%);

            background-size: 350px 350px;
            opacity: 0.35;
            animation: starsMove 90s linear infinite;
        }

        @keyframes starsMove {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-350px);
            }
        }

        /* Grandes formes circulaires */

        .orb {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(2px);
        }

        .orb-one {
            width: 500px;
            height: 500px;
            top: -200px;
            left: -150px;

            background: radial-gradient(
                circle,
                rgba(0, 180, 216, 0.17),
                rgba(0, 180, 216, 0.02) 65%,
                transparent 75%
            );
        }

        .orb-two {
            width: 600px;
            height: 600px;
            bottom: -300px;
            right: -200px;

            background: radial-gradient(
                circle,
                rgba(22, 219, 147, 0.12),
                rgba(22, 219, 147, 0.02) 65%,
                transparent 75%
            );
        }

        .orb-three {
            width: 220px;
            height: 220px;
            top: 25%;
            right: 10%;

            border: 1px solid rgba(0, 180, 216, 0.12);
            box-shadow:
                0 0 70px rgba(0, 180, 216, 0.06),
                inset 0 0 50px rgba(0, 180, 216, 0.04);
        }

        /* =========================
           HEADER
        ========================= */

        header {
            width: 100%;
            padding: 1.5rem 8%;

            display: flex;
            justify-content: space-between;
            align-items: center;

            border-bottom: 1px solid rgba(255,255,255,0.08);

            background: rgba(7, 23, 45, 0.55);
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

            background: linear-gradient(
                135deg,
                var(--accent-teal),
                var(--accent-mint)
            );

            color: var(--primary-blue);
            font-size: 1.3rem;
            font-weight: 800;

            box-shadow: 0 0 25px rgba(0,180,216,0.2);
        }

        .logo span {
            color: var(--accent-teal);
        }

        /* =========================
           BOUTONS
        ========================= */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;

            padding: 0.9rem 1.6rem;

            font-size: 0.95rem;
            font-weight: 600;

            text-decoration: none;
            border-radius: 50px;

            transition: all 0.3s ease;
        }

        .btn-primary {
            color: var(--primary-blue);

            background: linear-gradient(
                135deg,
                var(--accent-mint),
                #56EAB5
            );

            border: 1px solid rgba(22,219,147,0.5);

            box-shadow:
                0 5px 25px rgba(22,219,147,0.15);
        }

        .btn-primary:hover {
            transform: translateY(-3px);

            box-shadow:
                0 8px 35px rgba(22,219,147,0.3);

            background: #56EAB5;
        }

        .btn-arrow {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .btn:hover .btn-arrow {
            transform: translateX(5px);
        }

        /* =========================
           HERO
        ========================= */

        .hero {
            flex: 1;

            display: flex;
            align-items: center;
            justify-content: center;

            position: relative;
            z-index: 2;
        }

        .hero-content {
            max-width: 900px;
            text-align: center;
        }

        /* Badge */

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;

            padding: 0.7rem 1.3rem;

            border-radius: 50px;

            background: rgba(0,180,216,0.08);
            border: 1px solid rgba(0,180,216,0.22);

            color: #83DFF0;

            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 1.5px;

            margin-bottom: 2.5rem;
        }

        .label-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;

            background: var(--accent-mint);

            box-shadow: 0 0 12px var(--accent-mint);
        }

        /* Titre */

        .hero h1 {
            font-size: clamp(2.7rem, 6vw, 5rem);

            letter-spacing: -2px;

            font-weight: 750;

            margin-bottom: 1.8rem;
        }

        .hero h1 span {
            display: block;

            background: linear-gradient(
                90deg,
                var(--accent-teal),
                #80E6E2,
                var(--accent-mint)
            );

            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Description */

        .hero-description {
            max-width: 650px;

            margin: 0 auto 2.7rem;

            color: var(--text-muted);

            font-size: 1.1rem;
            line-height: 1.9;

            font-weight: 400;
        }

        /* Bouton principal */

        .hero .btn {
            padding: 1.1rem 2.2rem;
            font-size: 1rem;
        }

        /* Ligne décorative */

        .decorative-line {
            width: 65px;
            height: 3px;

            border-radius: 50px;

            background: linear-gradient(
                90deg,
                var(--accent-teal),
                var(--accent-mint),
                var(--accent-orange)
            );

            margin: 0 auto 2.5rem;
        }

        /* Informations en bas du hero */

        .hero-bottom {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;

            margin-top: 5rem;

            color: rgba(255,255,255,0.45);

            font-size: 0.78rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .hero-bottom span {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .hero-bottom span::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--accent-teal);
        }

        /* =========================
           FOOTER
        ========================= */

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

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 768px) {

            header {
                padding: 1.2rem 5%;
            }

            .logo {
                font-size: 1.1rem;
            }

            .logo-icon {
                width: 36px;
                height: 36px;
            }

            .header-btn {
                padding: 0.75rem 1.1rem;
                font-size: 0.85rem;
            }

            .hero {
                padding: 5rem 6%;
            }

            .hero h1 {
                letter-spacing: -1px;
            }

            .hero-description {
                font-size: 1rem;
            }

            .hero-bottom {
                flex-wrap: wrap;
                gap: 15px;
                margin-top: 4rem;
            }

            .orb-three {
                right: -100px;
            }
        }

        @media (max-width: 480px) {

            header {
                gap: 12px;
            }

            .logo {
                font-size: 0.95rem;
                gap: 8px;
            }

            .logo-icon {
                width: 32px;
                height: 32px;
                border-radius: 10px;
            }

            .header-btn {
                padding: 0.7rem 0.9rem;
                font-size: 0.75rem;
            }

            .hero {
                padding: 4rem 6%;
            }

            .hero-label {
                font-size: 0.65rem;
                letter-spacing: 1px;
            }

            .hero h1 {
                font-size: 2.7rem;
            }

            .hero-bottom {
                font-size: 0.65rem;
                gap: 12px;
            }

            .orb-one {
                width: 300px;
                height: 300px;
            }

            .orb-two {
                width: 350px;
                height: 350px;
            }
        }

        /* Accessibilité : réduction des animations */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }

    </style>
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

        <div class="logo">
            <div class="logo-icon">L</div>

            <div>
                Ludik <span>&</span> Serious
            </div>
        </div>

        <a href="adminpanel.php" class="btn btn-primary header-btn">
            Administration
            <span class="btn-arrow">→</span>
        </a>

    </header>


    <!-- CONTENU PRINCIPAL -->

    <main class="hero">

        <div class="hero-content">

            <div class="hero-label">
                <span class="label-dot"></span>
                BIENVENUE SUR LUDIK & SERIOUS
            </div>

            <div class="decorative-line"></div>

            <h1>
                Comprendre le numérique,
                <span>agir autrement.</span>
            </h1>

            </br>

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
        <p>
            © <?= date('Y') ?> - Ludik & Serious - Tous droits réservés
        </p>
    </footer>

</body>
</html>
