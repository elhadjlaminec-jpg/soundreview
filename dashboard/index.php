<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(ROLE_CRITIQUE);

$idUser = $_SESSION['user']['id'];

$requete = $pdo->prepare(
    "SELECT c.id, c.titre, c.note, c.date_creation, c.epingle,
            (SELECT COUNT(*) FROM likes l WHERE l.id_critique = c.id) AS nb_likes
     FROM critique c
     WHERE c.id_user = ?
     ORDER BY c.date_creation DESC, c.id DESC"
);
$requete->execute([$idUser]);
$mesCritiques = $requete->fetchAll();

$nbCritiques = count($mesCritiques);
$likesRecus = array_sum(array_column($mesCritiques, 'nb_likes'));
$moyenne = $nbCritiques > 0 ? array_sum(array_column($mesCritiques, 'note')) / $nbCritiques : 0;

$requete = $pdo->prepare(
    "SELECT c.id, c.titre, c.note, u.pseudo
     FROM likes l
     JOIN critique c ON c.id = l.id_critique
     JOIN user u ON u.id = c.id_user
     WHERE l.id_user = ?
     ORDER BY c.date_creation DESC"
);
$requete->execute([$idUser]);
$mesLikes = $requete->fetchAll();

$titre = 'Mon tableau de bord';
require __DIR__ . '/../includes/header.php';
?>

<section class="sr-hero d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="small fw-bold text-uppercase mb-1">Espace critique</p>
        <h1 class="mb-0">Salut <?= e($_SESSION['user']['pseudo']) ?></h1>
    </div>
    <a class="btn btn-sr" href="/soundreview/dashboard/creer.php"><i class="bi bi-plus-lg"></i> Nouvelle critique</a>
</section>

<div class="row g-3 mb-5">
    <div class="col-6 col-lg-3">
        <div class="sr-stat"><span class="sr-stat-chiffre"><?= $nbCritiques ?></span>critiques publiées</div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="sr-stat"><span class="sr-stat-chiffre"><?= $likesRecus ?></span>likes reçus</div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="sr-stat"><span class="sr-stat-chiffre"><?= number_format($moyenne, 1, ',', '') ?></span>note moyenne</div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="sr-stat"><span class="sr-stat-chiffre"><?= count($mesLikes) ?></span>critiques likées</div>
    </div>
</div>

<h2 class="h4 mb-3">Mes critiques</h2>

<?php if (empty($mesCritiques)): ?>
    <p class="text-muted-sr">Tu n'as encore rien publié. Lance-toi avec ta première critique !</p>
<?php else: ?>
    <div class="sr-liste mb-5">
        <?php foreach ($mesCritiques as $numero => $critique): ?>
            <?php $album = decouperTitre($critique['titre']); ?>
            <div class="sr-ligne">
                <span class="sr-ligne-numero"><?= $numero + 1 ?></span>
                <span class="sr-mini-pochette" style="<?= stylePochette((int) $critique['id']) ?>"><?= e(initialesAlbum($album['album'])) ?></span>
                <div class="sr-ligne-titre">
                    <a href="/soundreview/critique.php?id=<?= $critique['id'] ?>" class="fw-bold"><?= e($album['album']) ?></a>
                    <?php if ($critique['epingle']): ?>
                        <i class="bi bi-pin-angle-fill note" title="Épinglée"></i>
                    <?php endif; ?>
                    <div class="small text-muted-sr"><?= e($album['artiste']) ?></div>
                </div>
                <span class="d-none d-md-inline text-muted-sr small"><?= date('d/m/Y', strtotime($critique['date_creation'])) ?></span>
                <span class="note"><?= $critique['note'] ?>/10</span>
                <span class="text-muted-sr small text-nowrap"><i class="bi bi-heart-fill"></i> <?= $critique['nb_likes'] ?></span>
                <div class="d-flex gap-1">
                    <a class="btn sr-btn-icone" href="/soundreview/dashboard/modifier.php?id=<?= $critique['id'] ?>" title="Modifier"><i class="bi bi-pencil"></i></a>
                    <form method="post" action="/soundreview/dashboard/supprimer.php" onsubmit="return confirm('Supprimer cette critique ?');">
                        <?= champCsrf() ?>
                        <input type="hidden" name="id" value="<?= $critique['id'] ?>">
                        <button type="submit" class="btn sr-btn-icone sr-btn-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<h2 class="h4 mb-3">Critiques que j'ai likées</h2>

<?php if (empty($mesLikes)): ?>
    <p class="text-muted-sr">Aucun like pour l'instant.</p>
<?php else: ?>
    <div class="sr-liste">
        <?php foreach ($mesLikes as $critique): ?>
            <?php $album = decouperTitre($critique['titre']); ?>
            <div class="sr-ligne">
                <span class="sr-mini-pochette" style="<?= stylePochette((int) $critique['id']) ?>"><?= e(initialesAlbum($album['album'])) ?></span>
                <div class="sr-ligne-titre">
                    <a href="/soundreview/critique.php?id=<?= $critique['id'] ?>" class="fw-bold"><?= e($album['album']) ?></a>
                    <div class="small text-muted-sr"><?= e($album['artiste']) ?> · par <?= e($critique['pseudo']) ?></div>
                </div>
                <span class="note"><?= $critique['note'] ?>/10</span>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
