<?php
/**
 * views/profile/edit.php
 * @var \App\Models\User $user
 * @var string|null $success
 */
$titre = 'Profil';
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
?>

    <main class="page-shell">
        <section class="profile-panel">
            <div class="meta-row">
                <h1>Mon profil</h1>
                <span class="tag blue"><?= e($user->getUsername()) ?></span>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert success"><?= e($success) ?></div>
            <?php endif; ?>

            <div class="form-grid" style="margin-top: 18px;">
                <form method="post" action="<?= url('/profile') ?>">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <label>
                        Bio
                        <textarea name="bio" placeholder="Parlez de vous..."><?= e($user->getBio()) ?></textarea>
                    </label>

                    <label style="margin-top: 12px;">
                        Site web
                        <input type="url" name="website" value="<?= e($user->getWebsite()) ?>" placeholder="https://votre-site.fr">
                    </label>

                    <div class="form-footer" style="margin-top: 18px;">
                        <span class="tag orange">Sécurisé</span>
                        <button type="submit" class="primary-btn">Enregistrer</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
