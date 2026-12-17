<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);

$requete = $pdo->prepare(
    "SELECT c.id, c.titre, c.contenu, c.note, c.date_creation, c.epingle, c.id_user, u.pseudo,
            (SELECT COUNT(*) FROM likes l WHERE l.id_critique = c.id) AS nb_likes
     FROM critique c
     JOIN user u ON u.id = c.id_user
     WHERE c.id = :id"
);
$requete->execute(['id' => $id]);
$critique = $requete->fetch();

if (!$critique) {
    http_response_code(404);
    $titre = 'Critique introuvable';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="text-center py-5">
        <i class="bi bi-vinyl display-1 text-muted-sr"></i>
        <h1 class="mt-3">Critique introuvable</h1>
        <p class="text-muted-sr mb-4">Cette critique n'existe pas ou a été supprimée.</p>
        <a class="btn btn-sr" href="/soundreview/index.php">Retour à l'accueil</a>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$requete = $pdo->prepare(
    "SELECT cat.nom
     FROM categorie cat
     JOIN critique_categorie cc ON cc.id_categorie = cat.id
     WHERE cc.id_critique = :id
     ORDER BY cat.nom"
);
$requete->execute(['id' => $id]);
$categories = $requete->fetchAll(PDO::FETCH_COLUMN);

$dejaLike = false;
if (estConnecte()) {
    $requete = $pdo->prepare('SELECT 1 FROM likes WHERE id_user = :user AND id_critique = :id');
    $requete->execute(['user' => $_SESSION['user']['id'], 'id' => $id]);
    $dejaLike = (bool) $requete->fetch();
}

$album = decouperTitre($critique['titre']);
$titre = $album['album'];
require __DIR__ . '/includes/header.php';
?>

<a class="sr-lien-discret small d-inline-block mb-4" href="/soundreview/index.php">
    <i class="bi bi-chevron-left"></i> Toutes les critiques
</a>

<section class="sr-critique-entete mb-4">
    <div class="sr-pochette sr-pochette-grande mb-0" style="<?= stylePochette((int) $critique['id']) ?>">
        <span class="sr-pochette-initiales"><?= e(initialesAlbum($album['album'])) ?></span>
        <span class="sr-pochette-artiste"><?= e($album['artiste']) ?></span>
    </div>

    <div class="sr-critique-infos">
        <p class="small fw-bold text-uppercase mb-1">
            Critique d'album
            <?php if ($critique['epingle']): ?>
                · <span class="note"><i class="bi bi-pin-angle-fill"></i> Épinglée</span>
            <?php endif; ?>
        </p>
        <h1 class="sr-critique-titre"><?= e($album['album']) ?></h1>
        <p class="mb-3">
            <?php if ($album['artiste'] !== ''): ?>
                <span class="fw-bold"><?= e($album['artiste']) ?></span> ·
            <?php endif; ?>
            <span class="text-muted-sr">par <?= e($critique['pseudo']) ?> · <?= date('d/m/Y', strtotime($critique['date_creation'])) ?></span>
        </p>
        <?php foreach ($categories as $nomCategorie): ?>
            <span class="badge badge-categorie"><?= e($nomCategorie) ?></span>
        <?php endforeach; ?>
    </div>
</section>

<div class="d-flex align-items-center gap-3 mb-4">
    <span class="sr-note-rond sr-note-fixe"><?= $critique['note'] ?></span>
    <span class="text-muted-sr">sur 10</span>

    <?php if (estConnecte()): ?>
        <button type="button" class="btn-like fs-5 <?= $dejaLike ? 'actif' : '' ?>" data-id="<?= $critique['id'] ?>">
            <i class="bi <?= $dejaLike ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
            <span class="nb-likes"><?= $critique['nb_likes'] ?></span>
        </button>
    <?php else: ?>
        <a class="btn-like fs-5" href="/soundreview/connexion.php" title="Connecte-toi pour liker">
            <i class="bi bi-heart"></i> <?= $critique['nb_likes'] ?>
        </a>
    <?php endif; ?>
</div>

<?php if (estConnecte() && ($critique['id_user'] == $_SESSION['user']['id'] || roleActuel() >= ROLE_ADMIN)): ?>
    <div class="d-flex gap-2 mb-4">
        <a class="btn btn-sr-contour btn-sm" href="/soundreview/dashboard/modifier.php?id=<?= $critique['id'] ?>"><i class="bi bi-pencil"></i> Modifier</a>
        <form method="post" action="/soundreview/dashboard/supprimer.php" onsubmit="return confirm('Supprimer cette critique ?');">
            <?= champCsrf() ?>
            <input type="hidden" name="id" value="<?= $critique['id'] ?>">
            <button type="submit" class="btn btn-sr-contour btn-sm"><i class="bi bi-trash"></i> Supprimer</button>
        </form>
    </div>
<?php endif; ?>

<article class="sr-critique-contenu">
    <?= nl2br(e($critique['contenu'])) ?>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>
