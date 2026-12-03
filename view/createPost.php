<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($idPost) ? 'Modifier un post' : 'Créer un post' ?> - Ludik & Serious</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="background">
        <div class="stars"></div>
        <div class="orb orb-one"></div>
        <div class="orb orb-two"></div>
        <div class="orb orb-three"></div>
    </div>

    <header>
        <a href="index.php" class="logo">
            <div class="logo-icon">L</div>
            <div>Ludik <span>&</span> Serious</div>
        </a>
        <a href="index.php?controller=home&action=feed" class="btn btn-secondary btn-small">← Retour à mes publications</a>
    </header>

    <main class="centered">
        <section class="auth-card">
            <div class="card-icon">✎</div>
            <h1><?= isset($idPost) ? 'Modifier la publication' : 'Nouvelle publication' ?></h1>
            <p class="subtitle"><?= isset($idPost) ? 'Mettez à jour votre publication' : 'Partagez une actualité de votre projet' ?></p>
            <div class="decorative-line"></div>

            <?php /* Variables envoyées par PostController::create() : $erreurs, $valeurs, $projets (tableau de Projet), $csrfToken
                  En modification (PostController::edit()), $idPost contient l'id du post modifié. */ ?>
            <?php foreach ($erreurs as $erreur): ?>
                <div class="error"><?= htmlspecialchars($erreur) ?></div>
            <?php endforeach; ?>

            <!-- Le formulaire est envoyé à index.php, qui appelle PostController::create() -->
            <form action="<?= isset($idPost) ? 'index.php?controller=post&action=edit&id=' . (int) $idPost : 'index.php?controller=post&action=create' ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="form-group">
                    <label for="titre">Titre (max 50 caractères) :</label>
                    <input type="text" id="titre" name="titre" maxlength="50" required
                           value="<?= htmlspecialchars($valeurs['titre']) ?>">
                </div>

                <div class="form-group">
                    <label for="description">Description (max 100 caractères) :</label>
                    <textarea id="description" name="description" maxlength="100"><?= htmlspecialchars($valeurs['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="projet">Projet :</label>
                    <select id="projet" name="projet" required <?= $projets === [] ? 'disabled' : '' ?>>
                        <option value="" disabled <?= $valeurs['projet'] === '' ? 'selected' : '' ?>>-- Choisir un projet --</option>
                        <?php foreach ($projets as $projet): ?>
                            <option value="<?= $projet->getId() ?>"
                                <?= (string) $projet->getId() === $valeurs['projet'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($projet->getTitre()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if ($projets === []): ?>
                    <div class="error">Aucun projet n'existe encore : un administrateur doit d'abord en créer un.</div>
                <?php endif; ?>

                <button type="submit" class="btn btn-primary btn-block" <?= $projets === [] ? 'disabled' : '' ?>><?= isset($idPost) ? 'Enregistrer' : 'Publier' ?> <span class="btn-arrow">→</span></button>
            </form>
        </section>
    </main>

    <footer>
        <p>© <?= date('Y') ?> - Ludik & Serious - Tous droits réservés</p>
    </footer>

</body>
</html>
