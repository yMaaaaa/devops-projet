<?php

use App\Core\Auth;

/**
 * Barre de navigation verticale, incluse par le layout sur toutes les pages (utilisateur connecté).
 * Données fournies par App\Core\NavBar::data().
 *
 * @var array<string,int>      $stats
 * @var \App\Model\Projet[]    $projets
 * @var array<int,int>         $postsParProjet
 * @var string                 $currentPath
 * @var int|null               $currentProjet
 */

$isActive = static fn (bool $condition): string => $condition ? ' class="is-active" aria-current="page"' : '';
$initiales = mb_strtoupper(implode('', array_map(
    static fn (string $part): string => mb_substr($part, 0, 1),
    array_slice(explode(' ', (string) Auth::name()), 0, 2),
)));
?>
<aside class="sidenav" aria-label="Navigation">
    <section class="sidenav__section">
        <h2 class="sidenav__title">En chiffres</h2>
        <ul class="sidenav__stats">
            <?php foreach ($stats as $label => $value): ?>
                <li class="sidenav__stat">
                    <span><?= e($label) ?></span>
                    <strong><?= (int) $value ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <nav class="sidenav__section sidenav__section--scroll">
        <h2 class="sidenav__title">Projets</h2>
        <ul class="sidenav__links">
            <li>
                <a href="<?= e(url('/posts')) ?>"<?= $isActive($currentPath === '/posts' && $currentProjet === null) ?>>
                    <span>Tous les posts</span>
                    <span class="sidenav__badge"><?= (int) ($stats['Posts'] ?? 0) ?></span>
                </a>
            </li>
            <?php foreach ($projets as $projet): ?>
                <li>
                    <a href="<?= e(url('/posts?projet=' . $projet->getId())) ?>" title="<?= e($projet->getEquipe()) ?>"
                        <?= $isActive($currentPath === '/posts' && $currentProjet === $projet->getId()) ?>>
                        <span><?= e($projet->getTitre()) ?></span>
                        <span class="sidenav__badge"><?= $postsParProjet[$projet->getId()] ?? 0 ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if ($projets === []): ?>
            <p class="muted">Aucun projet.</p>
        <?php endif; ?>
    </nav>

    <!-- Profil, collé en bas de la barre -->
    <section class="sidenav__profile">
        <div class="sidenav__user">
            <div class="avatar"><?= e($initiales) ?></div>
            <div class="sidenav__user-text">
                <strong><?= e(Auth::name()) ?></strong>
                <span class="muted"><?= e(Auth::role()?->label()) ?></span>
            </div>
        </div>
        <div class="sidenav__profile-actions">
            <a class="btn btn--sm<?= $currentPath === '/profil' ? ' is-active' : '' ?>" href="<?= e(url('/profil')) ?>">Profil</a>
            <form method="post" action="<?= e(url('/logout')) ?>" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn--sm btn--danger">Déconnexion</button>
            </form>
        </div>
    </section>
</aside>
