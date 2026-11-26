
<?php
/**
 * Page Administration - Ludik & Serious
 * Espace d'administration en préparation.
 */
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Espace administration de Ludik & Serious.">

    <title>Administration - Ludik & Serious</title>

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
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-350px);
            }
        }

        /* Formes lumineuses */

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

            background: radial-gradient(
                circle,
                rgba(0, 180, 216, 0.17),
                transparent 70%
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
                transparent 70%
            );
        }

        .orb-three {
            width: 250px;
            height: 250px;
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

            box-shadow: 0 5px 25px rgba(22,219,147,0.15);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 35px rgba(22,219,147,0.3);
            background: #56EAB5;
        }

        .btn-secondary {
            color: var(--text-white);

            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.15);
        }

        .btn-secondary:hover {
            background: rgba(0,180,216,0.12);
            border-color: var(--accent-teal);
            transform: translateY(-3px);
        }

        /* =========================
           MAIN
        ========================= */

        main {
            flex: 1;

            display: flex;
            align-items: center;
            justify-content: center;

            position: relative;
            z-index: 2;
        }

        .admin-card {
            width: 100%;
            max-width: 650px;

            padding: 4rem 3rem;

            text-align: center;

            background: rgba(15, 43, 75, 0.55);

            border: 1px solid rgba(0,180,216,0.18);

            border-radius: 30px;

            backdrop-filter: blur(20px);

            box-shadow:
                0 25px 80px rgba(0,0,0,0.25),
                inset 0 1px 0 rgba(255,255,255,0.05);
        }

        /* Icône centrale */

        .admin-icon {
            width: 100px;
            height: 100px;

            margin: 0 auto 2rem;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 30px;

            font-size: 2.7rem;

            color: var(--accent-teal);

            background: linear-gradient(
                135deg,
                rgba(0,180,216,0.15),
                rgba(22,219,147,0.08)
            );

            border: 1px solid rgba(0,180,216,0.2);

            box-shadow: 0 0 45px rgba(0,180,216,0.08);
        }

        /* Badge */

        .status-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;

            padding: 0.65rem 1.2rem;

            border-radius: 50px;

            background: rgba(242,158,56,0.09);
            border: 1px solid rgba(242,158,56,0.25);

            color: #F5BB70;

            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1px;

            margin-bottom: 2rem;
        }

        .status-dot {
            width: 7px;
            height: 7px;

            border-radius: 50%;

            background: var(--accent-orange);

            box-shadow: 0 0 12px var(--accent-orange);
        }

        /* Titres */

        h1 {
            font-size: clamp(2rem, 5vw, 3.2rem);
            color: var(--text-white);

            margin-bottom: 1.3rem;

            letter-spacing: -1px;
        }

        h1 span {
            display: block;

            background: linear-gradient(
                90deg,
                var(--accent-teal),
                var(--accent-mint)
            );

            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .description {
            max-width: 480px;

            margin: 0 auto;

            color: var(--text-muted);

            font-size: 1rem;
            line-height: 1.8;
        }

        /* Séparateur */

        .decorative-line {
            width: 55px;
            height: 3px;

            margin: 2rem auto;

            border-radius: 50px;

            background: linear-gradient(
                90deg,
                var(--accent-teal),
                var(--accent-mint),
                var(--accent-orange)
            );
        }

        .admin-actions {
            margin-top: 2.3rem;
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

        @media (max-width: 600px) {

            header {
                padding: 1.2rem 5%;
                flex-direction: column;
                gap: 1rem;
            }

            .logo {
                font-size: 1.1rem;
            }

            main {
                padding: 3rem 5%;
            }

            .admin-card {
                padding: 3rem 1.5rem;
                border-radius: 24px;
            }

            .admin-icon {
                width: 80px;
                height: 80px;
                font-size: 2.2rem;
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

        <a href="index.php" class="btn btn-secondary">
            ← Retour à l'accueil
        </a>

    </header>


    <!-- CONTENU PRINCIPAL -->

    <main>

        <section class="admin-card">

            <div class="admin-icon">
                ✦
            </div>

            <div class="status-label">
                <span class="status-dot"></span>
                ESPACE EN CONSTRUCTION
            </div>

            <h1>
                Espace
                <span>Administration.</span>
            </h1>

            <div class="decorative-line"></div>

            <p class="description">
                Bienvenue dans l'espace d'administration de Ludik & Serious.

                Cet espace permettra prochainement de gérer les utilisateurs,
                les projets et les différentes activités de la plateforme.

                Nous préparons actuellement les prochaines fonctionnalités.
            </p>

            <div class="admin-actions">

                <a href="index.php" class="btn btn-primary">
                    Retour à l'accueil
                    <span>→</span>
                </a>

            </div>

        </section>

    </main>


    <!-- FOOTER -->

    <footer>
        <p>
            © <?= date('Y') ?> - Ludik & Serious - Tous droits réservés
        </p>
    </footer>

</body>
</html>