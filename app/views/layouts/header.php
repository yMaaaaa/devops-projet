<?php
$activePage = $activePage ?? '';
$currentUser = currentUser();
?>
<header class="topbar">
    <div class="brand-block">
        <a href="index.php" class="brand-link" aria-label="Retour à l'accueil">
            <img src="assets/img/ludik-serious-mark.svg" alt="Logo Ludik & Serious" class="brand-logo">
            <span class="brand-name">Ludik &amp; Serious</span>
        </a>
    </div>

    <nav class="main-nav" aria-label="Navigation principale">
        <a href="index.php" class="nav-link <?= $activePage === 'index' ? 'active' : '' ?>">Accueil</a>
        <a href="search.php" class="nav-link <?= $activePage === 'search' ? 'active' : '' ?>">Recherche</a>
        <a href="posts.php" class="nav-link <?= $activePage === 'posts' ? 'active' : '' ?>">Posts</a>
        <a href="history.php" class="nav-link <?= $activePage === 'history' ? 'active' : '' ?>">Historique</a>
        <?php if ($currentUser): ?>
            <a href="profile.php" class="nav-link <?= $activePage === 'profile' ? 'active' : '' ?>">Profil</a>
        <?php endif; ?>
    </nav>

    <div class="header-actions">
        <button type="button" class="theme-toggle" aria-label="Changer le thème">Thème sombre</button>
        <?php if ($currentUser): ?>
            <div class="user-pill">
                <span class="user-name"><?= e($currentUser['username']) ?></span>
                <a href="logout.php" class="logout-link">Déconnexion</a>
            </div>
        <?php else: ?>
            <a href="login.php" class="login-link">Connexion</a>
        <?php endif; ?>
    </div>
</header>
