<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="csrf" content="<?= jetonCsrf() ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? 'SoundReview') ?> · SoundReview</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/soundreview/assets/css/style.css?v=4" rel="stylesheet">
</head>
<body>
<div class="sr-app">
    <aside class="sr-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
        <div class="sr-bloc">
            <a class="sr-logo" href="/soundreview/index.php">
                <span class="sr-logo-icone"><i class="bi bi-vinyl-fill"></i></span>
                SoundReview
            </a>
            <nav class="sr-nav">
                <a class="<?= lienActif('/soundreview/index.php') ?>" href="/soundreview/index.php"><i class="bi bi-house-door-fill"></i> Accueil</a>
                <a href="/soundreview/index.php#filtres"><i class="bi bi-search"></i> Rechercher</a>
                <?php if (roleActuel() >= ROLE_CRITIQUE): ?>
                    <a class="<?= lienDossierActif('/dashboard/') ?>" href="/soundreview/dashboard/index.php"><i class="bi bi-collection-fill"></i> Mon tableau de bord</a>
                <?php endif; ?>
                <?php if (roleActuel() >= ROLE_ADMIN): ?>
                    <a class="<?= lienDossierActif('/admin/') ?>" href="/soundreview/admin/index.php"><i class="bi bi-shield-lock-fill"></i> Administration</a>
                <?php endif; ?>
            </nav>
        </div>
        <div class="sr-bloc sr-bloc-grand">
            <p class="sr-bloc-titre"><i class="bi bi-music-note-list"></i> Ta bibliothèque</p>
            <?php if (roleActuel() >= ROLE_CRITIQUE): ?>
                <div class="sr-encart">
                    <p class="fw-bold mb-1">Écris ta prochaine critique</p>
                    <p class="small mb-3">Partage ton avis sur un album qui t'a marqué.</p>
                    <a class="btn btn-light btn-sm rounded-pill fw-bold px-3" href="/soundreview/dashboard/creer.php">Nouvelle critique</a>
                </div>
            <?php elseif (estConnecte()): ?>
                <div class="sr-encart">
                    <p class="fw-bold mb-1">Like tes critiques préférées</p>
                    <p class="small mb-3">Retrouve les avis qui t'ont donné envie d'écouter.</p>
                    <a class="btn btn-light btn-sm rounded-pill fw-bold px-3" href="/soundreview/index.php">Explorer</a>
                </div>
            <?php else: ?>
                <div class="sr-encart">
                    <p class="fw-bold mb-1">Rejoins la communauté</p>
                    <p class="small mb-3">Crée un compte pour liker et publier des critiques d'albums.</p>
                    <a class="btn btn-light btn-sm rounded-pill fw-bold px-3" href="/soundreview/inscription.php">Créer un compte</a>
                </div>
            <?php endif; ?>
        </div>
    </aside>

    <div class="sr-principal">
        <header class="sr-topbar">
            <button class="btn sr-btn-rond d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <a class="sr-logo d-lg-none" href="/soundreview/index.php">SoundReview</a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <?php if (estConnecte()): ?>
                    <span class="sr-profil">
                        <span class="sr-avatar"><?= e(mb_strtoupper(mb_substr($_SESSION['user']['pseudo'], 0, 1))) ?></span>
                        <span class="d-none d-sm-inline"><?= e($_SESSION['user']['pseudo']) ?></span>
                    </span>
                    <a class="btn btn-sr-contour btn-sm" href="/soundreview/deconnexion.php">Déconnexion</a>
                <?php else: ?>
                    <a class="btn btn-link sr-lien-discret d-none d-sm-inline-block" href="/soundreview/inscription.php">S'inscrire</a>
                    <a class="btn btn-light rounded-pill fw-bold px-3 px-sm-4 text-nowrap" href="/soundreview/connexion.php">Se connecter</a>
                <?php endif; ?>
            </div>
        </header>
        <main class="sr-contenu">
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?= e($_SESSION['message']['type']) ?>"><?= e($_SESSION['message']['texte']) ?></div>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>
