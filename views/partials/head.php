<?php // views/partials/head.php : début de chaque page HTML (variable attendue : $titre) ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titre) ? e($titre) . ' | ' : '' ?>Ludik &amp; Serious</title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <script src="<?= asset('js/theme.js') ?>" defer></script>
</head>
<body data-theme="light">
