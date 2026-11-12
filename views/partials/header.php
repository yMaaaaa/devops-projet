<?php
// views/partials/header.php : barre de navigation (variable attendue : $activePage)
$activePage = $activePage ?? '';
$currentUser = currentUser();
?>
<header class="topbar">
    <div class="brand-block">
        <a href="<?= url('/') ?>" class="brand-link" aria-label="Retour à l'accueil">
            <img src="<?= asset('img/ludik-serious-mark.svg') ?>" alt="Logo Ludik & Serious" class="brand-logo">
            <span class="brand-name">Ludik &amp; Serious</span>
        </a>
    </div>

    <nav class="main-nav" aria-label="Navigation principale">
        <a href="<?= url('/') ?>" class="nav-link <?= $activePage === 'index' ? 'active' : '' ?>">Accueil</a>
        <a href="<?= url('/search') ?>" class="nav-link <?= $activePage === 'search' ? 'active' : '' ?>">Recherche</a>
        <a href="<?= url('/posts') ?>" class="nav-link <?= $activePage === 'posts' ? 'active' : '' ?>">Posts</a>
        <a href="<?= url('/history') ?>" class="nav-link <?= $activePage === 'history' ? 'active' : '' ?>">Historique</a>
        <?php if ($currentUser): ?>
            <a href="<?= url('/profile') ?>" class="nav-link <?= $activePage === 'profile' ? 'active' : '' ?>">Profil</a>
        <?php endif; ?>
    </nav>

    <div class="header-actions">
        <button type="button" class="theme-toggle" aria-label="Changer le thème">Thème sombre</button>
        <?php if ($currentUser): ?>
            <div class="user-pill">
                <span class="user-name"><?= e($currentUser['username']) ?></span>
                <a href="<?= url('/logout') ?>" class="logout-link">Déconnexion</a>
            </div>
        <?php else: ?>
            <a href="<?= url('/login') ?>" class="login-link">Connexion</a>
        <?php endif; ?>
    </div>
</header>
