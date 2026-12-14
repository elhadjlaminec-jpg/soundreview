<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(ROLE_ADMIN);

$nbUtilisateurs = $pdo->query('SELECT COUNT(*) FROM user')->fetchColumn();
$nbCritiques = $pdo->query('SELECT COUNT(*) FROM critique')->fetchColumn();
$nbLikes = $pdo->query('SELECT COUNT(*) FROM likes')->fetchColumn();
$nbEpinglees = $pdo->query('SELECT COUNT(*) FROM critique WHERE epingle = 1')->fetchColumn();

$dernieres = $pdo->query(
    "SELECT c.id, c.titre, c.note, c.date_creation, u.pseudo
     FROM critique c
     JOIN user u ON u.id = c.id_user
     ORDER BY c.date_creation DESC, c.id DESC
     LIMIT 5"
)->fetchAll();

$titre = 'Administration';
require __DIR__ . '/../includes/header.php';
?>

<section class="sr-hero mb-4">
    <p class="small fw-bold text-uppercase mb-1">Espace administrateur</p>
    <h1 class="mb-0">Administration</h1>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="sr-stat"><span class="sr-stat-chiffre"><?= $nbUtilisateurs ?></span>utilisateurs</div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="sr-stat"><span class="sr-stat-chiffre"><?= $nbCritiques ?></span>critiques</div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="sr-stat"><span class="sr-stat-chiffre"><?= $nbLikes ?></span>likes</div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="sr-stat"><span class="sr-stat-chiffre"><?= $nbEpinglees ?></span>critiques épinglées</div>
    </div>
</div>

<div class="row g-3 mb-5">
    <div class="col-md-6">
        <a class="sr-tuile" href="/soundreview/admin/critiques.php">
            <i class="bi bi-journal-text"></i>
            <h2 class="h5 mt-2 mb-1">Gérer les critiques</h2>
            <p class="text-muted-sr mb-0 small">Modifier, supprimer ou épingler n'importe quelle critique.</p>
        </a>
    </div>
    <div class="col-md-6">
        <a class="sr-tuile" href="/soundreview/admin/utilisateurs.php">
            <i class="bi bi-people-fill"></i>
            <h2 class="h5 mt-2 mb-1">Gérer les utilisateurs</h2>
            <p class="text-muted-sr mb-0 small">Changer les rôles ou supprimer un compte.</p>
        </a>
    </div>
</div>

<h2 class="h4 mb-3">Dernières critiques publiées</h2>
<div class="sr-liste">
    <?php foreach ($dernieres as $critique): ?>
        <?php $album = decouperTitre($critique['titre']); ?>
        <div class="sr-ligne">
            <span class="sr-mini-pochette" style="<?= stylePochette((int) $critique['id']) ?>"><?= e(initialesAlbum($album['album'])) ?></span>
            <div class="sr-ligne-titre">
                <a href="/soundreview/critique.php?id=<?= $critique['id'] ?>" class="fw-bold"><?= e($album['album']) ?></a>
                <div class="small text-muted-sr"><?= e($album['artiste']) ?> · par <?= e($critique['pseudo']) ?></div>
            </div>
            <span class="d-none d-md-inline text-muted-sr small"><?= date('d/m/Y', strtotime($critique['date_creation'])) ?></span>
            <span class="note"><?= $critique['note'] ?>/10</span>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
