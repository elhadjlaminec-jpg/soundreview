<?php
// En-tête commun : <head>, Bootstrap (thème sombre), barre de navigation selon le rôle
// Responsable : Membre 5
// Utilisation : $titre = 'Accueil'; require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? 'SoundReview') ?> · SoundReview</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/soundreview/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="/soundreview/index.php">Sound<span>Review</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/soundreview/index.php">Critiques</a></li>
                <?php if (roleActuel() >= ROLE_CRITIQUE): ?>
                    <li class="nav-item"><a class="nav-link" href="/soundreview/dashboard/index.php">Mon tableau de bord</a></li>
                <?php endif; ?>
                <?php if (roleActuel() >= ROLE_ADMIN): ?>
                    <li class="nav-item"><a class="nav-link" href="/soundreview/admin/index.php">Administration</a></li>
                <?php endif; ?>
                <?php if (estConnecte()): ?>
                    <li class="nav-item"><span class="nav-link text-muted-sr"><?= e($_SESSION['user']['pseudo']) ?></span></li>
                    <li class="nav-item"><a class="nav-link" href="/soundreview/deconnexion.php">Déconnexion</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/soundreview/connexion.php">Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-sr btn-sm ms-lg-2" href="/soundreview/inscription.php">Créer un compte</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
