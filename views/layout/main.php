<?php

use App\Core\Auth;
use App\Core\Env;
use App\Core\Session;
use App\Core\View;

/** @var string $content  HTML de la vue, injecté par View::render() */
/** @var string|null $title */
/** @var array|null $navBar  données de la barre verticale (App\Core\NavBar), null si déconnecté */

$appName = Env::get('APP_NAME', 'Ludik Serious');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($title) ? "$title · $appName" : $appName) ?></title>
    <meta name="color-scheme" content="light">
    <link rel="icon" type="image/svg+xml" href="<?= e(url('/assets/img/ludik-serious-mark.svg')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/app.css')) ?>">
</head>
<body>
<header class="topbar">
    <div class="container topbar__inner">
        <a class="brand" href="<?= e(url('/')) ?>">
            <img class="brand__logo" src="<?= e(url('/assets/img/ludik-serious-mark.svg')) ?>" alt="">
            <span><?= e($appName) ?></span>
        </a>

        <?php if (Auth::check()): ?>
            <nav class="nav">
                <a href="<?= e(url('/posts')) ?>">Posts</a>
                <a href="<?= e(url('/projets')) ?>">Projets</a>
                <a class="btn btn--secondary btn--sm" href="<?= e(url('/posts/create')) ?>">+ Nouveau post</a>
                <a class="nav__user" href="<?= e(url('/profil')) ?>"><?= e(Auth::name()) ?> · <?= e(Auth::role()?->label()) ?></a>
            </nav>
        <?php endif; ?>
    </div>
</header>

<div class="container<?= !empty($navBar) ? ' app-layout' : '' ?>">
    <?php if (!empty($navBar)): ?>
        <?= View::partial('partials/navBar', $navBar) ?>
    <?php endif; ?>

    <main class="app-main">
        <?php foreach (Session::pullFlashes() as $flash): ?>
            <div class="alert alert--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>

        <?= $content ?>
    </main>
</div>

<footer class="footer container">
    <?= e($appName) ?> — les idées de l'équipe, au même endroit
</footer>
</body>
</html>
